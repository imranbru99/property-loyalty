<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0447_record', function (Blueprint $table) {
            $table->id();
            $table->string('member_code');
            $table->unsignedInteger('points_balance')->default(0);
            $table->string('tier_name');
            $table->decimal('money_amount', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->string('source_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0447_record');
    }
};
