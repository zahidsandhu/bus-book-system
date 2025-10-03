<?php

namespace App\Interfaces\Admin;

interface TerminalInterface
{
    public function saveOrUpdate( $request, int $id = null);
    
    public function getList(): mixed;
    
    public function detail(int $id);
    public function delete(int $id): bool;
    
}