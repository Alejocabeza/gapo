<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index(string $plan)
    {
        // En un caso real, aquí validaríamos que el plan existe en la DB
        $plans = [
            'pro' => ['name' => 'Pro', 'price' => '$49,99'],
            'business' => ['name' => 'Business', 'price' => '$100'],
        ];

        if (! isset($plans[$plan])) {
            return redirect()->route('pricing');
        }

        return view('checkout', [
            'plan' => $plan,
            'planData' => $plans[$plan],
        ]);
    }

    public function process(Request $request)
    {
        $plan = $request->input('plan');
        
        // Simulamos el proceso de pago
        // En producción, aquí integraríamos Stripe/PayPal
        
        session(['selected_plan' => $plan]);
        
        return redirect()->route('register')->with('success', "Plan {$plan} seleccionado. Ahora puedes registrarte.");
    }
}
