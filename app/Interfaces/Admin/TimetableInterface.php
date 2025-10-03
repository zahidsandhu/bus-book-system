<?php

namespace App\Interfaces\Admin;

interface TimetableInterface
{
    public function saveOrUpdate($request);

    public function getAll();

    public function activeBan(int $id, string $status);

    public function delete(int $id);

    public function detail(int $id);
}
