<?php
namespace App\Interfaces\Admin;

interface BusInterface
{
    public function createOrUpdate($dto, int|string|null $id = null): mixed;

    public function getList(): mixed;

    public function delete(int $id): bool;
    public function activeBan(int $id,$status); 

    public function getDetail(int $id): mixed;
    
}
