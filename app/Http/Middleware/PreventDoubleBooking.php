<?php

namespace App\Http\Middleware;

use App\Models\Booking;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventDoubleBooking
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('post') && $request->route()->named('tickets.bookings.store')) {
            $ticketId = $request->route('id');
            
            
            $existingBooking = Booking::where('user_id', auth()->id())
                ->where('ticket_id', $ticketId)
                ->whereIn('status', ['pending', 'confirmed'])
                ->first();

            if ($existingBooking) {
                return response()->json([
                    'error' => 'You have already booked this ticket',
                    'existing_booking_id' => $existingBooking->id,
                    'existing_booking_status' => $existingBooking->status,
                    'message' => 'You can only book each ticket type once'
                ], 409);
            }
        }

        return $next($request);
    }
}
