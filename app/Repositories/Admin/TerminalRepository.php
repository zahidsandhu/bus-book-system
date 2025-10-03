<?php
namespace App\Repositories\Admin;
use App\Models\Admin\Terminal;
use App\Models\Admin\TerminalStop;
use App\Models\Admin\Stop;
use App\Interfaces\Admin\TerminalInterface;

class TerminalRepository implements TerminalInterface
{
    public function saveOrUpdate($request, int $id = null)
    {
        // return $request->to_city_name;
       $check_save =  Terminal::updateOrCreate(
                        ['id' => $id],
                        [
                           "terminal_name" => $request->city_name,
                           "to_city_name" => $request->to_city_name,
                            ]
                        );
        
        foreach($request->terminal_name as $key => $val){
         $get_id =   TerminalStop::updateOrCreate(
            [
                'id' =>  $request->terminal_update_id[$key]
            ],
            [
                'terminal_id' => $check_save->id,
                'city_terminal_name' => $val,
            ]
            );
            
            if($request->stop_update == 0){
                $stop_field_name = 'stop_name_'.$key;
                if(!empty($request->$stop_field_name)){
                
                    $stop_array = explode(',',$request->$stop_field_name);
                    foreach($stop_array as $stop_val){
                        Stop::updateOrCreate(
                        [
                            'id' =>  0
                        ],
                        [
                            'terminal_stop_id' => $get_id->id,
                            'stop_name' => $stop_val,
                        ]);
                    }
                }
            }
           
        }
        
       return $check_save; 
    }

    public function getList(): mixed{
        return Terminal::where('status',1)->latest()->with('terminalStop')->get();
    }
    public function detail(int $id){
        return Terminal::with('terminalStop')->find($id);
    }

    public function delete(int $id): bool{
        $terminal = Terminal::find($id);
         
         if(!$terminal){
             return false;
         }
         $terminal->delete();
         return true;
    }
    
}
