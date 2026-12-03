<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0447_crew', function (Blueprint $table) {
            $table->id();
            $table->string('badge_code');
            $table->text('crew_note')->nullable();
            $table->string('language_name');
            $table->boolean('active_crew')->default(false);
            $table->date('review_on')->nullable();
            $table->boolean('overtime_ok')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0447_crew');
    }
};
