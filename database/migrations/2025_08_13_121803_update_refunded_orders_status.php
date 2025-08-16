<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateRefundedOrdersStatus extends Migration
{
    public function up()
    {
        // Only run if 'refunded' exists in status column
        if (DB::table('orders')->where('status', 'refunded')->exists()) {
            DB::table('orders')
                ->where('status', 'refunded')
                ->update([
                    'status' => 'cancelled', 
                    'payment_status' => 'refunded'
                ]);
        }
    }

    public function down()
    {
        // Optional: Revert logic if needed
        DB::table('orders')
            ->where('status', 'cancelled')
            ->where('payment_status', 'refunded')
            ->update([
                'status' => 'refunded',
                'payment_status' => 'paid' // or previous state
            ]);
    }
}