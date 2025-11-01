<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Services\PaymentService;

class PaymentController extends Controller
{

    protected $paymentService;

    
    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function processPayment(Request $request, $bookingId) // CHANGE METHOD NAME
    {
        $booking = Booking::with('ticket')->findOrFail($bookingId);

        // Check if user owns this booking
        if ($booking->user_id != auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Check if payment already exists
        if ($booking->payment) {
            return response()->json(['error' => 'Payment already processed'], 400);
        }

        // USE PAYMENT SERVICE INSTEAD OF DIRECT LOGIC
        $paymentMethod = $request->get('payment_method', 'mock');
        $result = $this->paymentService->processPayment($booking, $paymentMethod);

        return response()->json($result, $result['success'] ? 200 : 400);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $bookingId)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $payment = Payment::with(['booking.user', 'booking.ticket.event'])->findOrFail($id);

        // Check if user owns this payment or is admin
        if ($payment->booking->user_id != auth()->id() && auth()->user()->role != 'admin') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json($payment);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
