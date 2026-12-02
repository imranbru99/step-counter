<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('step_days', function (Blueprint $table) {
            $table->id();
            $table->date('for_date')->nullable();
            $table->unsignedInteger('steps')->default(0);
            $table->string('source');
            $table->unsignedInteger('goal')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('step_days');
    }
};
