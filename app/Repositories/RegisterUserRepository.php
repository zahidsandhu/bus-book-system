<?php
namespace App\Repositories;

use App\Models\User;
use App\Interfaces\RegisterUserInterface;
use Illuminate\Support\Facades\Hash;

class RegisterUserRepository implements RegisterUserInterface
{
    public function saveOrUpdate( $dto, int $id = null): User
    {
        return User::updateOrCreate(['id' => $id], $dto->toArray());
    }

    public function getList($type = null): mixed
    {
        $users = User::when($type, function ($query, $type) {
        return $query->where('type', $type);
                })
                ->latest()->with('terminal')
                ->get();
        return $users;
    }

    public function getDetail(int $id): mixed
    {
        return User::findOrFail($id);
    }

    public function delete(int $id): bool
    {
        $user = User::find($id);
         
         if(!$user){
             return false;
         }
         $user->delete();
         return true;
    }
    public function activeBan($id,$status){
        $user = User::find($id);
        if(!$user){
             return ['message'=>'User not exist','type'=>'info'];
         }
         $user->status = $status;
         if($user->save()){
             return ['message'=>"status successfully update",'type'=>'success'];
         }
         return ['message'=>"Something went wrong while updating status",'type'=>'error'];
         
    }
}
