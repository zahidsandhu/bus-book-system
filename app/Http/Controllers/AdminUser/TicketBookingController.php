<?php

namespace App\Http\Controllers\AdminUser;

use App\Models\Admin\Terminal;
use App\Models\Admin\Bus;
use App\Models\Admin\RouteFare;
use App\Models\Admin\Timetable;
use App\Models\Admin\TerminalStop;
use App\Models\AddBusToBooking;
use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use App\Models\SeatBooking;
use App\Traits\ResponseTrait;

class TicketBookingController extends Controller
{
    use ResponseTrait;

    public function index()
    {
    
        $userAuth = session('user_auth');
        if (!$userAuth) {
            return redirect()->route('dashboard.view')->with([
                'message' => 'Your session has expired. Please login again.',
                'alert-type' => 'error'
            ]);
        }

        $terminalId = $userAuth->terminal_id ?? null;
        $cityTerminalId = $userAuth->city_terminal ?? null;

        if (!$terminalId || !$cityTerminalId) {
            return redirect()->route('dashboard.view')->with([
                'message' => 'Missing terminal information for the current user.',
                'alert-type' => 'error'
            ]);
        }

        $data['time_data'] = Terminal::where('id', $terminalId)->where('status', 1)
            ->select('id', 'terminal_name', 'to_city_name', 'regular_price', 'discount_price')
            ->with('timetablesAccordingUser')
            ->get();
// return session('route_fear');


        $data['time_table'] = Timetable::where([
            'terminal_id' => $terminalId,
            'terminal_stop_id' => $cityTerminalId,
            'status' => 1
        ])->with('stopTimetable')->get();

        $data['terminal_data'] = TerminalStop::where('id', $cityTerminalId)->first();

        // Check if terminal stop exists
        if (!$data['terminal_data']) {
            return redirect()->route('dashboard.view')->with([
                'message' => 'Terminal stop not found',
                'alert-type' => 'error'
            ]);
        }
        //   $data['terminal_data']->id;
        $data['bus_list'] = Bus::where('status', 1)->get();
        return view('admin_user/booking/booking', $data);
    }
    
    // public function AddBusForBooking(Request $request){
    //     try{
    //                 $check_create = AddBusToBooking::firstOrCreate(
    //                                 [
    //                                     'date' => $request->date,
    //                                     'travel_time'=>$request->travel_time,
    //                                     'from_terminal'=> $request->from_terminal,
    //                                     'to_terminal'=> $request->to_terminal,
    //                                     ],
    //                                 $request->all()
    //                             );
    //             if ($ticket->wasRecentlyCreated) {
    //                 // SeatBooking::where()-update([
    //                 //         'add_bus_to_booking'=> $check_create->id
    //                 //     ]);
    //               return response()->json([ 
    //                         'status' =>true,
    //                         'message' => 'bus successfully add',
    //                   ]);
                   
    //             }else{
    //                 return response()->json([
    //                         'status' =>true,
    //                         'message' => 'bus successfully update',
    //                   ]);
                    
    //             }
    //         } catch (QueryException $e) {
    //             return response()->json([
    //                         'status' =>false,
    //                         'message' => "Database error: " . $e->getMessage(),
    //                   ]);
            
    //     } catch (\Exception $e) {
    //         return response()->json([
    //                         'status' =>false,
    //                         'message' => "An unexpected error occurred: " . $e->getMessage(),
    //                   ]);
    //     }
    // }
}
