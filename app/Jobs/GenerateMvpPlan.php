<?php

namespace App\Jobs;

use App\Models\MvpPlan;
use App\Models\PainPoint;
use App\Services\AI\DeepSeekService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateMvpPlan implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * The maximum number of seconds the job should run.
     */
    public int $timeout = 300;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $painPointId,
        public int $userId
    ) {}

    /**
     * Execute the job.
     */
    public function handle(DeepSeekService $deepSeekService): void
    {
        $painPoint = PainPoint::find($this->painPointId);

        if (! $painPoint) {
            Log::error('Pain point not found', ['id' => $this->painPointId]);

            return;
        }

        // Update plan status to generating
        $mvpPlan = MvpPlan::where('pain_point_id', $painPoint->id)
            ->where('user_id', $this->userId)
            ->first();

        if ($mvpPlan) {
            $mvpPlan->update(['status' => MvpPlan::STATUS_GENERATING]);
        }

        try {
            // Generate MVP plan using DeepSeek
            $planContent = $deepSeekService->generateMvpPlan($painPoint, $this->userId);

            // Update plan with generated content
            if ($mvpPlan) {
                $mvpPlan->update([
                    'plan_content' => $planContent,
                    'status' => MvpPlan::STATUS_COMPLETED,
                ]);
            }

            Log::info('MVP plan generated successfully', [
                'pain_point_id' => $painPoint->id,
                'user_id' => $this->userId,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to generate MVP plan', [
                'pain_point_id' => $painPoint->id,
                'error' => $e->getMessage(),
            ]);

            if ($mvpPlan) {
                $mvpPlan->update(['status' => MvpPlan::STATUS_FAILED]);
            }

            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(?\Throwable $exception): void
    {
        Log::error('GenerateMvpPlan job failed', [
            'pain_point_id' => $this->painPointId,
            'user_id' => $this->userId,
            'error' => $exception?->getMessage(),
        ]);

        // Update plan status to failed
        $mvpPlan = MvpPlan::where('pain_point_id', $this->painPointId)
            ->where('user_id', $this->userId)
            ->first();

        if ($mvpPlan) {
            $mvpPlan->update(['status' => MvpPlan::STATUS_FAILED]);
        }
    }
}
