<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TiketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tiket = [
        [
        'customer_name'  => 'Raka Pratama',
        'customer_email' => 'raka.pratama@example.com',
        'category_id'    => 1, // Reguler Pass
        'event_date'     => '2027-01-18',
        'quantity'       => 2,
        'unit_price'     => 250000.00,
        'total_price'    => 500000.00,
        'status'         => 'confirmed',
        'created_at'     => now(),
        'updated_at'     => now(),
    ],
        ];
        DB::table('ticket_bookings')->insert($tiket);
    }
}
