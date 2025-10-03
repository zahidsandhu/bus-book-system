<?php
namespace App\DTO\Admin;

class BusDTO
{
    public function __construct(
        public string $bus_name,
        public string $bus_no,
        public ?string $uan_no,
        public int $seats,
        public ?string $type,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            $data['bus_name'],
            $data['bus_no'],
            $data['uan_no'] ?? null,
            $data['seats'],
            $data['type'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'bus_name' => $this->bus_name,
            'bus_no'   => $this->bus_no,
            'uan_no'   => $this->uan_no,
            'seats'    => $this->seats,
            'type'     => $this->type,
        ];
    }
}
