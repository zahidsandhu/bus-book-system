<?php

namespace App\Http\Controllers;
use App\Services\SeatBookingService;
use App\Services\AblyService;
use Illuminate\Http\Request;
use App\Models\Admin\Timetable;
use App\Models\SeatBooking;
use App\Models\BookingInfo;
use App\Models\AddBusToBooking;
use Session;
 
class SeatBookingController extends Controller
{
    protected $ablyService;
    

    public function __construct(AblyService $ablyService){
        $this->ablyService = $ablyService;
    }
    
    public function getSeatList(Request $request,SeatBookingService $service){
        
        $service->releaseExpiredHolds();
        $data = $service->getList($request);
        
        // Check if the service returned an error response
        if (isset($data->getData()->status) && $data->getData()->status === 'error') {
            return $data;
        }
        
        return response()->json([
                'response' => true,
                'listData' =>$data,
            ]);
    }
    
    public function releaseExpired(SeatBookingService $service){
        $result = $service->releaseExpiredHolds();
        
    }
    
    public function CheckSeatExist(Request $request,SeatBookingService $service){
        // return $request->all();
        // return session()->all();
         
        // $check_booked = $service->clearDeclarationSession();
        $check_booked = $service->checkSeatExist($request);
        
        // If service returned a JSON response (error case), return it as-is
        if ($check_booked instanceof \Illuminate\Http\JsonResponse) {
            return $check_booked;
        }
        
        // Otherwise, it's a boolean; respond accordingly
        return response()->json([
            'response' => (bool) $check_booked,
            'dataSaved' => $request->all()
        ], 200, ['Content-Type' => 'application/json']);
        
        
    }
    
    

    public function CheckAvailableSeats(Request $request, SeatBookingService $service){
        try {
            // Get timetable data first
            $timetable = \App\Models\Admin\Timetable::where(['id' => $request->timetable_id])->first();
            
            // Check if timetable exists
            if (!$timetable) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Timetable not found'
                ], 404);
            }
            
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
                    'is_available' => !$existingBookings->has($i) || $existingBookings[$i]->seat_status != 2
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
    }

    function confirmHoldingSeats(Request $request){
        $session = session('user_auth');
        $user_id = $session->id;
        $terminal_id = $session->terminal->id;
        try {
            \DB::beginTransaction();
            // Basic validation
            $validated = validator($request->all(), [
                'cnic_no' => 'required|string|max:20',
                'passenger_name' => 'required|string|max:255',
                'phone_no' => 'nullable|string|max:20',
                'dob' => 'nullable|date',
                'city' => 'nullable|string|max:255',
                'gender' => 'nullable|in:male,female',
                'fare_per_seat' => 'nullable|integer|min:0',
                'total_fare' => 'nullable|integer|min:0',
                'cash_receive' => 'nullable|integer|min:0',
                'change_over' => 'nullable|integer|min:0',
                'payment_type' => 'nullable|in:cash,phone',
                'payment_status' => 'nullable|in:0,1',
                'hotal_i_status' => 'nullable|in:0,1',
                'seat' => 'nullable|integer|min:0',
            ]);

            if ($validated->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $validated->errors()->first(),
                    'errors' => $validated->errors(),
                ], 422);
            }

            $passenger_info = BookingInfo::create([
                'terminal_id'  => $terminal_id,
                'cnic_no' => $request->input('cnic_no'),
                'passenger_name' => $request->input('passenger_name'),
                'phone_no' => $request->input('phone_no'),
                'dob' => $request->input('dob'),
                'city' => $request->input('city'),
                'gender' => $request->input('gender'),
                'total_seats' => (int) $request->input('seat', 0),
                'fare_per_seat' => (int) $request->input('fare_per_seat', 0),
                'total_fare' => (int) $request->input('total_fare', 0),
                'cash_receive' => (int) $request->input('cash_receive', 0),
                'booked_by' => $user_id,
                'change_over' => (int) $request->input('change_over', 0),
                'payment_type' => $request->input('payment_type'),
                'payment_status' => 1,
                'hotal_i_status' => $request->boolean('hotal_i_status') ? 1 : 0,
            ]);
            
            // Determine seat numbers to book
            $seatNumbers = [];
            if ($request->filled('selected_seats')) {
                $raw = $request->input('selected_seats');
                if (is_string($raw)) {
                    $seatNumbers = array_filter(array_map('trim', explode(',', $raw)));
                } elseif (is_array($raw)) {
                    $seatNumbers = $raw;
                }
            } elseif ($request->filled('selected_seat')) {
                $seatNumbers = [$request->input('selected_seat')];
            }
            
            // Create SeatBooking records for each selected seat
            $createdSeats = [];
            foreach ($seatNumbers as $sn) {
                $createdSeats[] = SeatBooking::create([
                    'booking_info_id' => $passenger_info->id,
                    'city_terminal'  => $request->input('city_terminal'),
                    'departure'      => $request->input('from_terminal'),
                    'destination'    => $request->input('to_terminal'),
                    'travel_date'    => $request->input('travel_date'),
                    'travel_time'    => $request->input('travel_time'),
                    'seat_number'    => (int) $sn,
                    'expires_at'     => null,
                    'seat_status'    => 2, // mark as booked on confirm
                    'arrival_time'   => null,
                    'regular_price'  => null,
                    'discount_price' => null,
                    'updated_by'     => $user_id,
                ]);
            }
            
            \DB::commit();
            
            return response()->json([
                'status' => 'success',
                'message' => 'Passenger info saved successfully',
                'data' => [
                    'booking_info' => $passenger_info,
                    'seat_bookings' => $createdSeats,
                ]
            ]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('ConfirmHoldingSeats Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateStatus(Request $request){
        // return $request->all();
         $booking = SeatBooking::where(['seat_status'=>2,'id' => $request->seat_id])->first();
        
        if ($booking) {
            $booking_info = BookingInfo::find($booking->booking_info_id); 
            
            if($request->seat_status == 2 && $request->status == "cash"){
                // update related bookingInfo payment_type
                if ($booking_info) {
                    $booking_info->payment_type = $request->status;
                    $booking_info->cash_receive = $booking_info->total_fare;
                    $booking_info->payment_status = 1;
                    $booking_info->save();
                }
            }elseif($request->seat_status == 3 && $request->status == "cash"){
                $this->cashSeatCancel($booking_info,$booking);
                
            }elseif($request->seat_status == 3 && $request->status == "phone"){
                $this->phoneSeatCancel($booking_info,$booking);
            }
            return response()->json(['success' => true, 'message' => 'Status updated']);
        }
        return response()->json(['success' => false, 'message' => 'Booking not found'], 404);
        
        
    // if ($booking) {
        // if ($request->seat_status == 0) {
        //     $booking->booking_info_id = null; // better to use null instead of ''
        // }

        // $booking->seat_status = $request->seat_status;
        // $booking->save();

        // update related bookingInfo payment_type
        // if ($booking->bookingInfo) {
        //     $booking->bookingInfo->payment_type = $request->status;
        //     $booking->bookingInfo->save();
        // }
        
    }
    
    // cash pay book honay wali seat cancel
    public function cashSeatCancel($booking_info,$booking){
        if($booking_info->total_seats > 1){
                $booking_info->total_seats = $booking_info->total_seats - 1;
                $booking_info->total_fare = $booking_info->total_fare - $booking_info->fare_per_seat;
                $booking_info->change_over = $booking_info->change_over + $booking_info->fare_per_seat;
                
                $booking_info->save();
                
                $booking->seat_status = 3;
                
                $booking->save();
                
            }else{
                $booking_info->total_seats = $booking_info->total_seats - 1;
                $booking_info->total_fare = $booking_info->total_fare - $booking_info->fare_per_seat;
                $booking_info->change_over = $booking_info->change_over + $booking_info->fare_per_seat;
                $booking_info->payment_status = 0;
                
                $booking_info->save();
                
                $booking->seat_status = 3;
                
                 $booking->save();
            }
    }
    // phone  pay book honay wali seat cancel
    public function phoneSeatCancel($booking_info,$booking){
        if($booking_info->total_seats > 1){
            $booking_info->total_seats = $booking_info->total_seats - 1;
            $booking_info->total_fare = $booking_info->total_fare - $booking_info->fare_per_seat;
            $booking_info->payment_status = 0;
            
            $booking_info->save();
            
            $booking->seat_status = 3;
            
             $booking->save();
            
        }else{
            $booking_info->total_seats = $booking_info->total_seats - 1;
            $booking_info->total_fare = $booking_info->total_fare - $booking_info->fare_per_seat;
            $booking_info->payment_status = 0;
            
            $booking_info->save();
            
            $booking->seat_status = 3;
            
             $booking->save();
        }
    }
    
        public function AddBusForBooking(Request $request){
        try{
                    $check_create = AddBusToBooking::firstOrCreate(
                                    [
                                        'terminal_id' => $request->terminal_id,
                                        'date' => $request->travel_date,
                                        'travel_time'=>$request->travel_time,
                                        'from_terminal'=> $request->from_terminal,
                                        'to_terminal'=> $request->to_terminal,
                                        'bus_number' => $request->bus_no,
                                        
                                        ],
                                    $request->all()
                                );
                if ($check_create->wasRecentlyCreated) {
                    SeatBooking::where([
                            'terminal_id'=>$request->terminal_id,
                            'departure' =>$request->from_terminal,
                            'travel_date' =>$request->travel_date ,
                            'travel_time' => $request->travel_time ,
                            'seat_status' => 2
                        ])->update([
                            'add_bus_to_booking'=> $check_create->id
                        ]);
                   return response()->json([ 
                            'status' =>true,
                            'message' => 'bus successfully add',
                       ]);
                   
                }else{
                    SeatBooking::where([
                            'terminal_id'=>$request->terminal_id,
                            'departure' =>$request->from_terminal,
                            'travel_date' =>$request->travel_date ,
                            'travel_time' => $request->travel_time ,
                            'seat_status' => 2
                        ])->update([
                            'add_bus_to_booking'=> $check_create->id
                        ]);
                    return response()->json([
                            'status' =>true,
                            'message' => 'bus successfully update',
                       ]);
                    
                }
            } catch (QueryException $e) {
                return response()->json([
                            'status' =>false,
                            'message' => "Database error: " . $e->getMessage(),
                       ]);
            
        } catch (\Exception $e) {
            return response()->json([
                            'status' =>false,
                            'message' => "An unexpected error occurred: " . $e->getMessage(),
                       ]);
        }
    }

 
}
