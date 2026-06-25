<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Redis;
use App\Models\Payment;

class ListenOrderCreated extends Command
{
    protected $signature = 'listen:order';
    protected $description = 'Listen order.created event from Redis and process payment automatically';

    public function handle()
    {
        $this->info('Listening to channel [order.created]...');

        Redis::subscribe(['order.created'], function ($message) {
            $data = json_decode($message, true);

            if (!$data || !isset($data['order_id'])) {
                $this->error('Invalid payload received');
                return;
            }

            $this->info('Order masuk: order_id ' . $data['order_id']);

            try {
                $payment = Payment::create([
                    'order_id' => $data['order_id'],
                    'amount'   => $data['total_price'] ?? $data['amount'] ?? 0,
                    'status'   => 'SUCCESS',
                    'method'   => 'auto',
                ]);

                $this->info('Payment berhasil disimpan: ID ' . $payment->id);

                Redis::connection('publisher')->publish(
                    'payment.success',
                    json_encode([
                        'event'      => 'payment.success',
                        'payment_id' => $payment->id,
                        'order_id'   => $payment->order_id,
                        'amount'     => $payment->amount,
                        'status'     => $payment->status,
                        'paid_at'    => $payment->created_at,
                    ])
                );

                $this->info('Event payment.success dikirim untuk order_id: ' . $payment->order_id);

            } catch (\Exception $e) {
                $this->error('Gagal proses payment: ' . $e->getMessage());
            }
        });
    }
}
