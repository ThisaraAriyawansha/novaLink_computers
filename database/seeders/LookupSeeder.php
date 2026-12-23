<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Lookup rows the app relies on (products.status_id, payments.payment_status_id).
 * IDs match DB/novalink_computers_3.sql.
 */
class LookupSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('payment_statuses')->upsert([
            ['id' => 1, 'status_name' => 'Pending'],
            ['id' => 2, 'status_name' => 'Paid'],
            ['id' => 3, 'status_name' => 'Fail'],
        ], ['id'], ['status_name']);

        DB::table('product_status')->upsert([
            ['id' => 1, 'status_name' => 'Active'],
            ['id' => 2, 'status_name' => 'Inactive'],
            ['id' => 4, 'status_name' => 'Active'],
        ], ['id'], ['status_name']);
    }
}
