<?php

namespace App\Interfaces;

use App\DTO\RegisterUserDTO;

interface RegisterUserInterface
{
    public function saveOrUpdate( $dto, int $id = null): mixed;
    
    public function getList($type = null): mixed;
    
    public function getDetail(int $id): mixed;
    
    public function delete(int $id): bool;
    
    public function activeBan(int $id,int $status);
}
