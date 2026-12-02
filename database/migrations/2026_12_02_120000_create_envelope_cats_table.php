<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('envelope_cats', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->decimal('cap', 12, 2)->default(0);
            $table->boolean('rolls')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('envelope_cats');
    }
};
