<?php


namespace App\Data;

class PingData
{
    public function __construct(
        public string $uuid,
        public int    $battery_percent,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            uuid: $data['uuid'],
            battery_percent: (int)$data['battery_percent'],
        );
    }
}
