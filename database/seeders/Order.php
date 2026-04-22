<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Order extends Seeder
{
    public function run(): void
    {
        $userIds = DB::table('users')->pluck('id')->toArray();

        if (empty($userIds)) {
            $this->command->warn('Tidak ada user di database. Seeder Order dilewati.');
            return;
        }

        foreach (range(1, 10) as $i) {
            DB::table('orders')->insert([
                'invoice_number' => 'INV-' . strtoupper(Str::random(8)),
                'order_date' => Carbon::now()->subDays(rand(0, 30)),
                'total_price' => rand(50000, 300000),
                'payment_method' => collect(['cash', 'transfer'])->random(),
                'address' => 'Jl. Contoh Alamat No. ' . rand(1, 100),
                'users_id' => collect($userIds)->random(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}