<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0329_diary', function (Blueprint $table) {
            $table->id();
            $table->string('next_step');
            $table->dateTime('happened_at')->nullable();
            $table->text('entry_body')->nullable();
            $table->unsignedInteger('minutes_spent')->default(0);
            $table->decimal('cost_impact', 12, 2)->default(0);
            $table->boolean('public_flag')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0329_diary');
    }
};
