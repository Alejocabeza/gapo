<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\GenerateMvpPlan;
use App\Models\MvpPlan;
use App\Models\PainPoint;
use App\Services\ScrapingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PainPointController extends Controller
{
    public function __construct(
        protected ScrapingService $scrapingService
    ) {}

    /**
     * GET /api/pain-points - Listar dolencias disponibles (feed público)
     */
    public function index(Request $request): JsonResponse
    {
        $query = PainPoint::query()
            ->orderBy('score_v', 'desc')
            ->orderBy('created_at', 'desc');

        // Filtrar por fuente
        if ($request->has('source')) {
            $query->fromSource($request->input('source'));
        }

        // Filtrar por límite de score
        if ($request->has('min_score')) {
            $query->where('score_v', '>=', $request->input('min_score'));
        }

        // Paginación
        $perPage = $request->input('per_page', 20);
        $painPoints = $query->paginate($perPage);

        return response()->json([
            'data' => $painPoints->items(),
            'meta' => [
                'current_page' => $painPoints->currentPage(),
                'last_page' => $painPoints->lastPage(),
                'per_page' => $painPoints->perPage(),
                'total' => $painPoints->total(),
            ],
        ]);
    }

    /**
     * POST /api/pain-points - Ing새 dolorencia (endpoint interno)
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'raw_text' => 'required|string|min:10|max:5000',
            'source' => 'required|string|in:reddit,twitter,tiktok,instagram,facebook,hackernews',
            'frequency' => 'nullable|integer|min:0|max:10',
            'difficulty' => 'nullable|integer|min:0|max:10',
            'sentiment' => 'nullable|integer|min:0|max:10',
        ]);

        try {
            $metrics = null;
            if ($validated['frequency'] ?? false) {
                $metrics = [
                    'frequency' => $validated['frequency'],
                    'difficulty' => $validated['difficulty'] ?? 5,
                    'sentiment' => $validated['sentiment'] ?? 5,
                ];
            }

            $painPoint = $this->scrapingService->ingestPainPoint(
                $validated['raw_text'],
                $validated['source'],
                $metrics
            );

            return response()->json([
                'message' => 'Pain point created successfully',
                'data' => $painPoint,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * POST /api/pain-points/{id}/reserve - Reservar una dolencia
     * Usa lockForUpdate() para evitar reservas concurrentes
     */
    public function reserve(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Verificar límite de reservas (máximo 3)
        $activeReservations = $user->painPoints()
            ->where('is_reserved', true)
            ->count();

        $limits = $user->getPlanLimits();

        if ($activeReservations >= $limits['reservations']) {
            return response()->json([
                'message' => "Maximum reservation limit reached ({$limits['reservations']})",
            ], 422);
        }

        // Usar transacción con lockForUpdate() para evitar race conditions
        $painPoint = DB::transaction(function () use ($id, $user) {
            $painPoint = PainPoint::withoutGlobalScope('available')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (! $painPoint) {
                abort(404, 'Pain point not found');
            }

            if ($painPoint->is_reserved) {
                abort(422, 'Pain point already reserved');
            }

            // Reservar la dolencia
            $painPoint->update([
                'is_reserved' => true,
                'user_id' => $user->id,
            ]);

            // Dispatch broadcast event
            \App\Events\PainPointReserved::dispatch($painPoint);

            return $painPoint;
        });

        Log::info('Pain point reserved', [
            'pain_point_id' => $painPoint->id,
            'user_id' => $user->id,
        ]);

        return response()->json([
            'message' => 'Pain point reserved successfully',
            'data' => $painPoint,
        ]);
    }

    /**
     * POST /api/pain-points/{id}/generate-mvp - Generar plan MVP
     */
    public function generateMvp(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $painPoint = PainPoint::withoutGlobalScope('available')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->where('is_reserved', true)
            ->first();

        if (! $painPoint) {
            return response()->json([
                'message' => 'Pain point not found or not reserved by you',
            ], 404);
        }

        // Verificar límite de planes MVP por mes (máximo 5)
        $currentMonth = now()->startOfMonth();
        $monthlyPlans = $user->mvpPlans()
            ->where('created_at', '>=', $currentMonth)
            ->count();

        $limits = $user->getPlanLimits();

        if ($monthlyPlans >= $limits['mvps']) {
            return response()->json([
                'message' => "Monthly MVP plan limit reached ({$limits['mvps']})",
            ], 422);
        }

        // Crear registro de plan MVP
        $mvpPlan = MvpPlan::create([
            'pain_point_id' => $painPoint->id,
            'user_id' => $user->id,
            'plan_content' => [],
            'status' => MvpPlan::STATUS_PENDING,
        ]);

        // Dispatch job para generar el plan
        GenerateMvpPlan::dispatch($painPoint->id, $user->id);

        Log::info('MVP plan generation queued', [
            'pain_point_id' => $painPoint->id,
            'user_id' => $user->id,
            'plan_id' => $mvpPlan->id,
        ]);

        return response()->json([
            'message' => 'MVP plan generation started',
            'data' => $mvpPlan,
        ]);
    }

    /**
     * GET /api/pain-points/my-reservations - Mis reservas
     */
    public function myReservations(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $reservations = $user->painPoints()
            ->withoutGlobalScope('available')
            ->where('is_reserved', true)
            ->with('mvpPlans')
            ->orderBy('updated_at', 'desc')
            ->get();

        return response()->json([
            'data' => $reservations,
        ]);
    }
}
