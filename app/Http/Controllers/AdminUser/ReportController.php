<?php
namespace App\Http\Controllers\AdminUser;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\Timetable;
use App\Models\SeatBooking;
use App\Models\BookingInfo;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Get timetable data first
            // $timetable = \App\Models\Admin\Timetable::where(['id' => $request->timetable_id])->first();
            
            // // Check if timetable exists
            // if (!$timetable) {
            //     return response()->json([
            //         'status' => 'error',
            //         'message' => 'Timetable not found'
            //     ], 404);
            // }
            
            // Get existing seat bookings for this route and date
            $existingBookings = SeatBooking::where([
                'travel_time' => $request->travel_time,
                'travel_date' => $request->travel_date,
                'city_terminal' => $request->city_terminal,
                'departure' => $request->from_terminal,
                'destination' => $request->to_terminal,
            ])->select('seat_number', 'seat_status')->get()->keyBy('seat_number');
            
            // Create array of all seats with their status
            $allSeats = [];
            for ($i = 1; $i <= 44; $i++) {
                $allSeats[] = [
                    'seat_number' => $i,
                    'seat_status' => $existingBookings->has($i) ? $existingBookings[$i]->seat_status : 0,
                    'is_available' => !$existingBookings->has($i) || $existingBookings[$i]->seat_status == 0
                ];
            }
            
            // Count available seats
            $availableCount = collect($allSeats)->where('is_available', true)->count();

            $existingBookingsInfo = BookingInfo::whereHas('seatBookings', function($query) use ($request) {
                $query->where([
                    'travel_time'   => $request->travel_time,
                    'travel_date'   => $request->travel_date,
                    'city_terminal' => $request->city_terminal,
                    'departure'     => $request->from_terminal,
                    'destination'   => $request->to_terminal,
                    'seat_status'   => 2,
                ]);
            })->with('seatBookings')->get();
            
            
            return response()->json([
                'booking_info_list' => $existingBookingsInfo,
                'status' => 'success',
                'message' => 'Seat availability checked successfully',
                'data' => [
                    'all_seats' => $allSeats,
                    'available_count' => $availableCount,
                    'total_seats' => 44,
                    'booked_seats' => 44 - $availableCount
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('CheckAvailableSeats Error: ' . $e->getMessage());
            
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while checking seat availability',
                'error' => $e->getMessage()
            ], 500);
        }

        // return view('admin_user/receipt/office_receipt');
    }
    public function policePrint()
    {
        return view('admin_user/receipt/police_receipt');
    }
    public function officePrint()
    {
        return view('admin_user/receipt/office_receipt');
    }
}