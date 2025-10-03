<?php

namespace App\Services\Admin;

use App\Interfaces\Admin\TerminalInterface;

class TerminalServices
{
    public function __construct(protected TerminalInterface $repo) {}

    public function createOrUpdate( $request, int $id = null): mixed{
        return $this->repo->saveOrUpdate($request, $id);
    }

    public function getList(): mixed{ 
        return $this->repo->getList();
    }
    public function getDetail(int $id){ 
        return $this->repo->detail($id);
    }
    public function destroy(int $id): bool{
        return $this->repo->delete($id);
    }
   
}
