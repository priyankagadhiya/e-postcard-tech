<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('postcards', function (Blueprint $table) {
            $table->id();
            $table->string('recipient_name');
            $table->string('street_1');
            $table->string('street_2')->nullable();
            $table->string('city', 50);
            $table->string('state', 50);
            $table->string('zip_code', 10);
            $table->text('message');
            $table->string('cover_text', 50)->nullable();
            $table->string('file')->nullable();
            $table->string('shared_link', 50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('postcards');
    }
};
