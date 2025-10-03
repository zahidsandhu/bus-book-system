<?php

namespace App\Services;

use App\Interfaces\RegisterUserInterface;

class RegisterUserService
{
    public function __construct(protected RegisterUserInterface $repo) {}

    public function createOrUpdate( $dto, int $id = null): mixed
    {
        return $this->repo->saveOrUpdate($dto, $id);
    }

    public function getList($type = null): mixed
    {
        return $this->repo->getList($type);
    }

    public function getDetail(int $id): mixed
    {
        return $this->repo->getDetail($id);
    }

    public function destroy(int $id): bool{
        return $this->repo->delete($id);
    }
    public function userActiveBan(int $id , int $status){
        return $this->repo->activeBan($id,$status);
    }
    
}
