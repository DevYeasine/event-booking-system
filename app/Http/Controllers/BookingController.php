<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Ticket;
use App\Notifications\BookingConfirmed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (auth()->user()->role !== 'customer') {
            return response()->json(['error' => 'Only customers can view bookings'], 403);
        }

        $bookings = Booking::with(['ticket.event', 'payment'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return response()->json($bookings);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $ticketId)
    {
        // Only customers can book tickets
        if (auth()->user()->role !== 'customer') {
            return response()->json(['error' => 'Only customers can book tickets'], 403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $ticket = Ticket::findOrFail($ticketId);

        // Check ticket availability
        if ($ticket->quantity < $request->quantity) {
            return response()->json(['error' => 'Not enough tickets available'], 400);
        }

        DB::transaction(function () use ($request, $ticket, $ticketId) {
            // Create booking
            $booking = Booking::create([
                'user_id' => auth()->id(),
                'ticket_id' => $ticketId,
                'quantity' => $request->quantity,
                'status' => 'confirmed'
            ]);

            // Update ticket quantity
            $ticket->decrement('quantity', $request->quantity);

            // Create mock payment
            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $ticket->price * $request->quantity,
                'status' => 'success'
            ]);

            $booking->user->notify(new BookingConfirmed($booking));
        });

        return response()->json(['message' => 'Booking confirmed successfully'], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $booking = Booking::with('ticket')->findOrFail($id);

        // Check if user owns this booking
        if ($booking->user_id != auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if ($booking->status === 'cancelled') {
            return response()->json(['error' => 'Booking already cancelled'], 400);
        }

        DB::transaction(function () use ($booking) {
            // Update booking status
            $booking->update(['status' => 'cancelled']);

            // Return tickets to available quantity
            $booking->ticket->increment('quantity', $booking->quantity);

            // Update payment status to refunded
            $booking->payment->update(['status' => 'refunded']);
        });

        return response()->json(['message' => 'Booking cancelled successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
