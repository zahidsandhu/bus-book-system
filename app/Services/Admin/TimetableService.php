<?php

namespace App\Services\Admin;
use App\Models\Admin\RouteFare;
use App\Models\Admin\Terminal;
use App\Interfaces\Admin\TimetableInterface;

class TimetableService
{

    public function __construct(TimetableInterface $timetableRepo){
        $this->timetableRepo = $timetableRepo;
    }

    public function createAndUpdate($request)
    {
       return $this->timetableRepo->saveOrUpdate($request);
    }
    
    public function FareList(){
        return $results = Terminal::with('terminalStopWithFare')
                                      ->where('status',1)
                                      ->get();
    }
    
    public function updateCreateRouteFare($request){
        // return $request->regular_price;
        foreach($request->terminal_stop_id as $key => $value){
            if($key == 0 && isset($request->regular_price[$key]) ){
                Terminal::where('id', $request->terminal_id)->update([
                        'regular_price' => $request->regular_price[$key],
                        'discount_price' => $request->discount_price[$key] ?? 0,
                    ]);
            }else{
                if(isset($request->regular_price[$key])){
                        RouteFare::updateOrCreate(
                            [
                                'terminal_id' => $request->terminal_id,
                                'terminal_stop_id' => $request->terminal_stop_id[$key],
                                'stop_id' => $request->stop_id[$key],
                                'from' => $request->departure[$key],
                                'to' => $request->destination[$key],
                            ],
                            [
                                'terminal_id' => $request->terminal_id,
                                'terminal_stop_id' => $request->terminal_stop_id[$key],
                                'stop_id' => $request->stop_id[$key],
                                'from' => $request->departure[$key],
                                'to' => $request->destination[$key],
                                'regular_price' => $request->regular_price[$key],
                                'discount_price' => $request->discount_price[$key] ?? 0,
                            ]);
                }
                
            }
        }
        
        return true;
    }

    public function getList()
    {
        return $this->timetableRepo->getAll();
    }

    public function changeStatus(int $id, string $status)
    {
       return $this->timetableRepo->activeBan($id, $status);
    }

    public function destroy(int $id)
    {
        return $this->timetableRepo->delete($id);
    }

    public function getDetail(int $id)
    {
        return $this->timetableRepo->detail($id);
    }
}
