<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('llm_cache')) {
            return;
        }

        Schema::create('llm_cache', function (Blueprint $table) {
            $table->id();
            $table->string('prompt_hash', 64)->unique();
            $table->text('prompt_text');
            $table->text('response_text');
            $table->json('context_data')->nullable();
            $table->integer('tokens_used')->default(0);
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('llm_cache');
    }
};
