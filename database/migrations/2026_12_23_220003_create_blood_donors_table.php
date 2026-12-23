<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_donors', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120);
            $table->string('blood_type', 5)->index();
            $table->string('phone', 30);
            $table->string('zone', 100);
            $table->string('availability', 80);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_donors');
    }
};
