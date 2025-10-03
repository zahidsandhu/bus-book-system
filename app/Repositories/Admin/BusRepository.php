<?php
namespace App\Repositories\Admin;

use App\Models\Admin\Bus;
// use App\DTO\BusDTO;
use App\Interfaces\Admin\BusInterface;

class BusRepository implements BusInterface
{
    public function createOrUpdate($dto, int|string|null $id = null): mixed
    {
        $data = $dto->toArray();
        return Bus::updateOrCreate(['id' => $id], $data);
    }

    public function getList(): mixed
    {
        return Bus::latest()->get();
    }

    public function delete(int $id): bool
    {
        $bus = Bus::findOrFail($id);
        return $bus->delete();
    }

    public function getDetail(int $id): mixed
    {
        return Bus::findOrFail($id);
    }
    public function activeBan($id,$status){ 
        $bus = Bus::find($id);
        if(!$bus){
             return ['message'=>'Bus not exist','type'=>'info'];
         }
         $bus->status = $status;
         if($bus->save()){
             return ['message'=>"status successfully update",'type'=>'success'];
         }
         return ['message'=>"Something went wrong while updating status",'type'=>'error'];
         
    }
}
