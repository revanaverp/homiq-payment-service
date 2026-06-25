<?php

namespace App\Services;

use Illuminate\Support\Facades\Redis;

class RedisQueueService
{
    /**
     * Publish event ke Redis list (queue)
     */
    public function publish(string $queue, array $data): void
    {
        Redis::rpush($queue, json_encode($data));
    }

    /**
     * Ambil 1 pesan dari queue (blocking pop, tunggu sampai ada data)
     * Timeout dalam detik, 0 = tunggu selamanya
     */
    public function consume(string $queue, int $timeout = 0): ?array
    {
        $result = Redis::blpop($queue, $timeout);

        if (!$result) {
            return null;
        }

        // blpop mengembalikan [queue_name, value]
        return json_decode($result[1], true);
    }
}
