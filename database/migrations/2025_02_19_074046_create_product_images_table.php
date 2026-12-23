<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductImagesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('product_images')) {
            Schema::create('product_images', function (Blueprint $table) {
                $table->id();
                // Must match products.id (signed INT) or the foreign key fails with errno 150.
                $table->integer('product_id');
                $table->string('image_path');
                $table->timestamps();
                $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            });
        }
    }
    

    public function down()
    {
        Schema::dropIfExists('product_images');
    }
}
