<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('products')) {
            return;
        }

        // `user_id` is added later by 2026_02_18_185420_add_user_id_to_products_table.
        Schema::create('products', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('name');
            $table->string('brand', 100);
            $table->string('type', 100)->nullable();
            $table->string('tags', 20)->nullable();
            $table->text('description')->nullable();
            $table->decimal('discounted_price', 10, 2)->nullable();
            $table->decimal('retail_price', 10, 2)->nullable();
            $table->string('warranty', 100)->nullable();
            $table->string('in_stock', 50)->nullable();
            $table->integer('qty')->nullable()->default(0);
            $table->integer('status_id');
            $table->string('image')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->date('deal_start')->nullable();
            $table->date('deal_end')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
