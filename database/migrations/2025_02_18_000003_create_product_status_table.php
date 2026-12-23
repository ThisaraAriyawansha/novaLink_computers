<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('product_status')) {
            return;
        }

        Schema::create('product_status', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('status_name', 100);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_status');
    }
};
