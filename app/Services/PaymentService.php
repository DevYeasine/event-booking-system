<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Booking;

class PaymentService
{
    public function processPayment(Booking $booking, $paymentMethod = 'mock')
    {
        
        $isSuccess = $this->simulatePayment($paymentMethod);
        
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => $booking->ticket->price * $booking->quantity,
            'status' => $isSuccess ? 'success' : 'failed'
        ]);

        
        $booking->update([
            'status' => $isSuccess ? 'confirmed' : 'cancelled'
        ]);

        return [
            'success' => $isSuccess,
            'payment' => $payment,
            'booking_status' => $booking->status,
            'message' => $isSuccess ? 'Payment processed successfully' : 'Payment failed. Please try again.'
        ];
    }

    private function simulatePayment($method)
    {
        
        $successRates = [
            'mock' => 85,  
            'card' => 90,   
            'bank' => 80,    
            'mobile' => 75  
        ];

        $rate = $successRates[$method] ?? $successRates['mock'];
        return rand(0, 100) < $rate;
    }
}