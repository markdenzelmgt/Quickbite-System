<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function showPayment($plan)
    {
        return view('payment', compact('plan'));
    }

    public function processPayment(Request $request)
    {
        // Simulate payment processing delay
        sleep(2);

        // Normally you'd validate card details here
        return redirect()->route('payment.success');
    }

    public function success()
    {
        return view('success');
    }
}
