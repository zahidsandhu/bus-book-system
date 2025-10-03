<?php

namespace App\Repositories\Admin;
use App\Interfaces\Admin\TimetableInterface;
use App\DTO\Admin\TimetableDTO;
use App\Models\Admin\Timetable;
use App\Models\Admin\StopTimeTable;

class TimetableRepository implements TimetableInterface
{
    public function saveOrUpdate($request)
    {
        // return $request;
        // return $request->terminal_stop_id;
        // terminal_id
        foreach($request->terminal_stop_id as $key => $value) {
            // return $value;
            $arrival_t = 'bus_arrival_time_'.$key;
            $departure_t = 'departure_time_'.$key;
            $destination_t = 'last_destination_time_'.$key;
            
            $online_status = 'online_booking_time_'.$key;
            
            $index = 1;
            
            foreach($request->$online_status as $key2 => $val){
                
                if(isset($request->$arrival_t[$key2]) && isset($request->$departure_t[$key2]) && isset($request->$destination_t[$key2])){
                    $last_id = TimeTable::create([
                        'terminal_id'           => $request->terminal_id,
                        'terminal_stop_id'      => $value,
                        'city_terminal_name'    => $request->terminal_name[$key],
                        'departure_destination' => $request->departure_destination,
                        'bus_arrival_time'      => $request->$arrival_t[$key2],
                        'bus_departure_time'    => $request->$departure_t[$key2],
                        'last_destination_time' => $request->$destination_t[$key2],
                        'online_booking_status' => $val,
                        
                    ]);
                    
                    $stop_name = 'stop_name_'.$value.$index; 
                   if($request->has($stop_name)){
                       
                    //   $stop = 'stop_name_'.$value.$index;
                      $stop_arrival = 'stop_bus_arrival_time_'.$value.$index;
                      $stop_departure = 'stop_departure_time_'.$value.$index;
                      $stop_online_status = 'stop_online_booking_time_'.$value.$index;
                      
                   
                       foreach($request->$stop_name as $key3 => $values){
                              if(isset($request->$stop_arrival[$key3]) && isset($request->$stop_departure[$key3]) ){ 
                               StopTimeTable::create([
                                        'timetable_id' => $last_id->id,
                                        'stop_name' => $request->$stop_name[$key3],
                                        'stop_bus_arrival_time' => $request->$stop_arrival[$key3],
                                        'stop_bus_departure_time' => $request->$stop_departure[$key3],
                                        'online_booking_status'  => $request->$stop_online_status[$key3],
                                   ]);
                           }
                       }
                       
                       
                   }
                       
                }
                $index +=1;
            }
        }
        
        return true;
    }

    public function getAll()
    {
       return $results = Timetable::with([
                                      'stopTimetable',
                                      'terminal:id,terminal_name,to_city_name,status'])
                                      ->where('status',1)
                                      ->get()->groupBy('city_terminal_name');
                                    //   ->groupBy(['terminal_id' ,'city_terminal_name']);
      return  $results->map(function ($item) {
            if($item->bus_arrival_time != ''){
                $item->bus_arrival_time = \Carbon\Carbon::parse($item->bus_arrival_time)->format("h:i A");
                // return $item;
            }else{
                $item->bus_arrival_time = "<span class='badge bg-danger'>Not Added</span>";
                // return $item;
            }
            if($item->bus_departure_time != ''){
                $item->bus_departure_time = \Carbon\Carbon::parse($item->bus_departure_time)->format("h:i A");
                // return $item;
            }else{
                $item->bus_departure_time = "<span class='badge bg-danger'>Not Added</span>";
                // return $item;
            }
            if($item->last_destination_time != ''){
                $item->last_destination_time = \Carbon\Carbon::parse($item->last_destination_time)->format("h:i A");
                // return $item;
            }else{
                $item->last_destination_time = "<span class='badge bg-danger'>Not Added</span>";
                // return $item;
            }
            return $item;
        });
        
        // Grouping: departure → destination → trips
        $grouped = $results->groupBy('departure')
            ->map(function ($group) {
                return $group->groupBy('destination')
                    ->map(function ($trips) {
                        return $trips->map(function ($trip) {
                            return [
                                'id' => $trip->id,
                                'terminal_id' => $trip->terminal_id,
                                'city_terminal' => $trip->city_terminal,
                                'time' => $trip->departure_time,
                                'arrival' => $trip->arrival_time,
                                'price' => $trip->regular_price,
                                'discount' => $trip->discount_price,
                                'status' => $trip->status,
                                'terminal' => $trip->terminal,
                            ];
                        });
                    });
            });

    return $grouped;
    }

    public function activeBan(int $id, string $status)
    {
        Timetable::where('id', $id)->update(['status' => $status]);
        return true;
    }

    public function delete(int $id)
    {
       return Timetable::where('id', $id)->delete();
        // return true;
    }

    public function detail(int $id)
    {
        $timetable = Timetable::find($id);
        return $timetable;
    }
}
