<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('bids')) {
            return;
        }

        Schema::create('bids', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('product_id');
            $table->decimal('bid_amount', 10, 2);
            $table->integer('customer_id')->nullable();
            $table->integer('status')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bids');
    }
};
