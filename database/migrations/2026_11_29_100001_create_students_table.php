<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('nis')->unique();
            $table->string('full_name');
            $table->string('nickname')->nullable();
            $table->string('education_level'); // TK, SD, SMP, SMA/SMK
            $table->string('grade')->nullable(); // kelas berapa
            $table->string('status')->default('active'); // active, inactive
            $table->string('photo')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
