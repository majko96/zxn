<?php

namespace App\Services;

use App\Data\PingData;
use App\Models\Ping;

class PingService
{
    public function storePing(PingData $data): Ping
    {
        return Ping::create([
            'uuid' => $data->uuid,
            'battery_percent' => $data->battery_percent,
        ]);
    }
}
