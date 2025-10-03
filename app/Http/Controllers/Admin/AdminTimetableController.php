<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\TimetableService;
use App\Http\Requests\Admin\TimetableRequest;
use App\Services\Admin\TerminalServices;
use Illuminate\Http\Request;
use App\Traits\ResponseTrait;
use App\Models\Admin\Timetable;
use App\Models\Admin\Terminal;

class AdminTimetableController extends Controller
{
    use ResponseTrait;
    public function __construct(TimetableService $service){
        $this->service = $service;
    } 
    
    public function index(TerminalServices $tservice){
        // return Terminal::select('id','terminal_name','to_city_name','status')
        //                 ->with([
        //                     'terminalWithOutStop:id,terminal_id,city_terminal_name,status',
        //                     'timetables:id,terminal_id,terminal_stop_id,departure_destination,city_terminal_name,bus_arrival_time,bus_departure_time,last_destination_time,online_booking_status'])
        //                 ->get();
        $data['time_list'] = $this->service->getList();
        return view('admin/timetable/timetable_list',$data);
    }
   public function FareList(){
       $data['fare_list'] = $this->service->FareList();
       return view('admin/timetable/route_fare_list',$data);
   }
   
    public function create(Request $request ,TerminalServices $tservice){
        // return $request->all();
         $data['terminal_list'] = $tservice->getList()->where('status',1);
         if($request->has('departure')){
            $data['departure'] = $request->departure;
            $data['no_of_departure'] = $request->no_of_departure;
            $data['search_data'] = $tservice->getDetail($request->terminals_id);
         }
        return view('admin/timetable/add_timetable',$data);
    }
    // TimetableRequest
    public function storeTimeTable(Request $request,TimetableService $service,$id=null){
        try{
            // return $request->all(); 
            $result = $service->createAndUpdate($request);
            $message = ($id == '')? "Timetable created successfully" :"Terminal data updated successfully";
            
            if($request->submit_button == 'admin.edit.timetable.view'){
                 return $this->notify($message,'success',route($request->submit_button,['terminal_id'=>base64_encode($request->terminal_id),'destination'=>base64_encode($request->destination)]));
            }elseif($request->submit_button == "admin.add.timetable.view" || $request->submit_button == "admin.timetable.list.view"){
                return $this->notify($message,'success',route($request->submit_button));
            }
                 return $this->notification($message,'success');
        }catch(Exception $e){
            \Log::error('Timetable create update failed', ['error' => $e->getMessage()]);
            
          return $this->notification('Something went wrong. Please try again. --'.$e->getMessage(),'error');
        }
    }
    
    public function storeRouteFare(Request $request,TimetableService $service,$id=null){
        try{
            // return $request->all(); 
            $result = $service->updateCreateRouteFare($request);
            $message = "Route fare created/updated successfully";
            
            if($request->submit_button == 'admin.add.terminal.time.view'){
               return $this->notification($message,'success');
                //  return $this->notify($message,'success',route($request->submit_button,['terminal_id'=>base64_encode($request->terminal_id),'destination'=>base64_encode($request->destination)]));
            }
            // elseif($request->submit_button == "admin.add.timetable.view" || $request->submit_button == "admin.timetable.list.view"){
                return $this->notify($message,'success',route($request->submit_button));
            // }
                //  return $this->notification($message,'success');
        }catch(Exception $e){
            \Log::error('Route fare create update failed', ['error' => $e->getMessage()]);
            
          return $this->notification('Something went wrong. Please try again. --'.$e->getMessage(),'error');
        }
    }
     
    public function terminalTime(Request $request ,TerminalServices $tservice,$id=''){
        
        if($request->has('city_terminal')){
            $data['terminal_id'] = base64_decode($request->city_terminal,true);
            $data['time_list'] = $tservice->getDetail($data['terminal_id']);
        }else if($id != ''){
            $data['terminal_id'] = base64_decode($id,true);
            $data['time_list'] = $tservice->getDetail($data['terminal_id']);
        }else{
            $data['terminal_id'] =0 ;
        }
         
        $data['terminal_list'] = $tservice->getList();
        return view('admin/timetable/add_terminal_fare',$data);
    }
    
     public function activeBanTimeTable($id,$status){
        $id = base64_decode($id , true);
        $status = base64_decode($status , true);
        $find = Timetable::find($id);
        if(!$find){
            return $this->notification('Something went wrong. Please try again.','error');
        }
        
        $find->status = $status;
        
        if($find->save()){
            return $this->notification('Timetable successfully update.','success');
        }
        return $this->notification('Something went wrong. Please try again.','error');
    }
    
    public function edit(TerminalServices $tservice ,$terminal_id ,$destination)
    {
        $terminal_id = base64_decode($terminal_id,true);
        $destination = base64_decode($destination,true);
        // $time_detail = $this->service->getDetail($id);
       $data['time_detail'] = Timetable::where(['terminal_id'=>$terminal_id,'destination'=>$destination])->get();
        $data['terminal_list'] = $tservice->getList()->where('status',1);
        
        if($data['time_detail']->count() > 0){
            return view('admin/timetable/edit_timetable',$data);
        }else{
            return view('admin/timetable/add_timetable',$data);
        }
    }
    public function deleteTimeTable($id){
        $id = base64_decode($id,true);
        
       $check_delete = $this->service->destroy($id);
       
       if($check_delete > 0){
           return response()->json([
                            'success' => true,
                            'message' => 'Data successfully deleted'
                        ]);
        //   return $this->notification("data successfully deleted",'success');
       }else{
           return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong. Please try again'
                ]);
        //   return $this->notification("Something went wrong. Please try again",'success');
       }
    }
}