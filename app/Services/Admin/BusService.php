<?php
namespace App\Services\Admin;

use App\Interfaces\Admin\BusInterface;

class BusService
{
    public function __construct(protected BusInterface $busRepository) {} 

    public function createOrUpdate($dto, int $id = null): mixed
    {
        return $this->busRepository->createOrUpdate($dto, $id);
    }

    public function getList(): mixed
    {
        return $this->busRepository->getList();
    }

    public function delete(int $id): bool
    {
        return $this->busRepository->delete($id);
    }
    public function busActiveBan(int $id ,$status)
    {
        return $this->busRepository->activeBan($id,$status);
    }

    public function getDetail(int $id): mixed
    {
        return $this->busRepository->getDetail($id);
    }
}
