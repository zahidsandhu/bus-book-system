<?php

namespace App\Services;
use App\Models\Admin\Timetable;
use App\Models\SeatBooking;
use App\Services\AblyService;

use Carbon\Carbon;
// use Exception;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Str;

class SeatBookingService
{
    protected $ablyService;

    public function __construct(AblyService $ablyService){
        $this->ablyService = $ablyService;
    }
    
    public function getList($request){
        $get_data = Timetable::where(['id'=>$request->timetable_id])->first();
        
        // Check if timetable exists
        if (!$get_data) {
            return response()->json([
                'status' => 'error',
                'message' => 'Timetable not found'
            ], 404);
        }
        
        $existingBooking = SeatBooking::where([
                                            'travel_time' => $request->travel_time,
                                            'travel_date' => $request->travel_date,
                                            'city_terminal' => $request->city_terminal,
                                            'departure' => $request->from_terminal,
                                            'destination' => $request->to_terminal,
                                            // 'departure' => $get_data->departure,
                                            // 'destination' => $get_data->destination,
                                        ])->select('seat_number','seat_status')->get()->keyBy('seat_number');
        $allSeats = [];
        for ($i = 1; $i <= 44; $i++) {
                $allSeats[] = [
                    'seat_number' => $i,
                    'seat_status' => $existingBooking->has($i) ? $existingBooking[$i]->seat_status : 0
                ];
            }
        return $allSeats;
    }
    public function releaseExpiredHolds(){
        $now = Carbon::now();
        $expired = SeatBooking::where('seat_status', 1)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', $now)
            ->get();

        $count = 0;
        foreach ($expired as $seat) {
            
            $count++;
            $messageData=[];
            
            $messageData = [
                    'status' => 'seat_released',
                    'travel_time' => $seat->travel_time,
                    'seat_number' => $seat->seat_number,
                    'travel_date' => $seat->travel_date,
                    'city_terminal' => $seat->city_terminal,
                    'timetable_id' => $seat->timetable_id,
                ];
                
                $hold_seat_delete = SeatBooking::find($seat->id);
                
                if ($hold_seat_delete) { // Check if seat exists
                $hold_seat_delete->expires_at = null;
                $hold_seat_delete->seat_status = 0;
                    if ($hold_seat_delete->save()) {
                        $this->ablyService->publishMessage($messageData);
                    } else {
                        \Log::error('Failed to released holding seat, seat no: ' . $seat->seat_number);
                    }
                }else{
                    \Log::error('Seat not found, table id: ' . $seat->id);
                }
            
        }
    }
    
    public function checkSeatExist($request){
        $this->releaseExpiredHolds();
        $terminal_id = session('user_auth')->terminal->id;
        $get_data = Timetable::where(['id'=>$request->timetable_id])->first();
        
        // Check if timetable exists
        if (!$get_data) {
            return response()->json([
                'status' => 'error',
                'message' => 'Timetable not found'
            ], 404);
        }
        
         $existingBooking = SeatBooking::where([
                                            'travel_time' => $request->travel_time,
                                            'seat_number' => $request->seat_number,
                                            'travel_date' => $request->travel_date,
                                            'terminal_id' => $terminal_id ?? 0,
                                            'city_terminal' => $request->city_terminal,
                                            'departure' => $request->from_terminal,
                                            'destination' => $request->to_terminal,
                                            // 'departure' => $get_data->departure,
                                            // 'destination' => $get_data->destination,
                                        ])->first();
          
                    if($existingBooking){
                        if($existingBooking->seat_status == 0){  // agr to data hay or seat time expire ho gia hay 
                                $existingBooking->update([
                                        'seat_status' => 1,
                                        'expires_at' => Carbon::now()->addMinutes(4),
                                    ]);
                                $messageData= [
                                'status' =>'seat_hold', 
                                'seat_number' => $request->seat_number,
                                'travel_time'=>$request->travel_time,
                                'travel_date'=>$request->travel_date,
                                'terminal_id' => $terminal_id ?? 0,
                                'city_terminal'=>$request->city_terminal,
                                'timetable_id'=>$request->timetable_id
                             ];
                             $this->setHoldingSession($get_data,$request);
                            $this->ablyService->publishMessage($messageData);
                            return true;
                        }else{ // agr to data hay or seat time expire nai huwa
                             $messageData = [
                                    'status' =>'seat_exist',
                                    'seat_number' => $request->seat_number,
                                    'travel_time'=>$request->travel_time,
                                    'travel_date'=>$request->travel_date,
                                    'terminal_id' => $terminal_id ?? 0,
                                    'city_terminal'=>$request->city_terminal,
                                    'timetable_id'=>$request->timetable_id
                                 ];
                            $this->ablyService->publishMessage($messageData);
                            return true;
                        }
                    
                    }else{  // agr hamay data mila he nai phar new create ho ga 
                        $check_hold = $this->holdSeat($get_data,$request) ;
                        
                        if($check_hold){
                             
                             $messageData= [
                                    'status' =>'seat_hold',
                                    'seat_number' => $request->seat_number,
                                    'travel_time'=>$request->travel_time,
                                    'travel_date'=>$request->travel_date,
                                    'terminal_id' => $terminal_id ?? 0,
                                    'city_terminal'=>$request->city_terminal,
                                    'timetable_id'=>$request->timetable_id
                                 ];
                            $this->ablyService->publishMessage($messageData);
                            return true;
                        }else{
                            \Log::error('seat not hold seat no is : '.$request->seat_number);
                            
                            $messageData = [
                                    'status' =>'error',
                                 ];
                            $this->ablyService->publishMessage($messageData);
                            return false;
                        }
                    }
    }
    
    public function holdSeat($data,$request){
        $terminal_id = session('user_auth')->terminal->id;
      $check_save =  SeatBooking::create([
                'travel_time' => $request->travel_time,
                'seat_number' => $request->seat_number,
                'travel_date' => $request->travel_date,
                'terminal_id' => $terminal_id ?? 0,
                'city_terminal' => $request->city_terminal,
                'departure' => $request->from_terminal,
                'destination' => $request->to_terminal,
                // 'departure' => $data->departure,
                // 'destination' => $data->destination,
                'seat_status' => 1,
                'expires_at' => Carbon::now()->addMinutes(4),
            ]);
         
        
        if($check_save){
            $this->setHoldingSession($data,$request);
            return true;
            
        }else{
            return false;
        }
    }
    public function setHoldingSession($data,$request){
        if(!session()->has('temp_seat_holding')){
           $this->declarationSession();
           $this->SetSessionValue($data,$request);
        }else{
            if(session('timetable_id') == $request->timetable_id && session('city_terminal') == $request->city_terminal){
                $this->SetSessionValue($data,$request);
            }else{
                // session clear ho ga or phar create ho ga or new data add ho ga 
                
                $this->clearDeclarationSession();
                $this->declarationSession();
                $this->SetSessionValue($data,$request);
            }
        }
         
    }
    
    public function declarationSession(){
           session(['temp_seat_holding'=>'exist_session']);
           session(['held_seats'=> []]);
           session(['travel_time'=>'']);
           session(['travel_date'=> '']);
           session(['city_terminal'=> '']);
           session(['timetable_id'=> '']);  
           session(['departure' => '']);
           session(['destination' => '']);
    }
    public function clearDeclarationSession(){
        session()->forget([
            'temp_seat_holding',
            'held_seats',
            'travel_time',
            'travel_date',
            'city_terminal',
            'timetable_id',
            'departure',
            'destination'
        ]);
    }
    public function SetSessionValue($data,$request){
        // Existing held seats session se lein
        $heldSeats = session()->get('held_seats', []);
        // Nayi seat add karen agar pehle se nahi hai
        if (!in_array($request->seat_number, $heldSeats)) {
            $heldSeats[] = $request->seat_number;
            // Session mein update karen
            session()->put('held_seats', $heldSeats);
            
            // Baaki travel info bhi session mein store karen
            session()->put('travel_time', $request->travel_time);
            session()->put('travel_date', $request->travel_date);
            session()->put('city_terminal', $request->city_terminal);
            session()->put('timetable_id', $request->timetable_id);
            session()->put('departure' , $request->from_terminal);
            session()->put('destination' , $request->to_terminal);
            // session()->put('departure' , $data->departure);
            // session()->put('destination' , $data->destination);
            
        }
    }
}