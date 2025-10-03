<?php

namespace App\DTO\Admin;

class TimetableDTO
{
    public string $terminal_id;
    public string $update_id;
    public string $departure;
    public string $destination;
    public ?string $departureTime;
    public ?string $arrivalTime;
    public ?string $regular_price;
    public ?string $discount_price;

    public function __construct(array $data)
    {
        $this->terminal_id   = $data['terminal_id'];
        $this->update_id     = $data['update_id'];
        $this->departure     = $data['departure'];
        $this->destination   = $data['destination'];
        $this->departureTime = $data['departure_time'] ?? null;
        $this->arrivalTime   = $data['arrival_time'] ?? null;
        $this->regular_price   = $data['regular_price'] ?? null;
        $this->discount_price   = $data['discount_price'] ?? null;
    }

    public static function fromArray(array $data): array
    {
        $timetables = [];

        $count = count($data['departure_time'] ?? []);

        for ($i = 0; $i < $count; $i++) {
            $timetables[] = new self([
                'terminal_id'    => $data['terminal_id'],
                'update_id'      => $data['update_id'][$i] ?? 0,
                'departure'      => $data['departure'],
                'destination'    => $data['destination'],
                'departure_time' => $data['departure_time'][$i] ?? null,
                'arrival_time'   => $data['arrival_time'][$i] ?? null,
                'regular_price'  => $data['regular_price'] ?? null,
                'discount_price' => $data['discount_price'] ?? null,
            ]);
        }

        return $timetables;
    }
}
