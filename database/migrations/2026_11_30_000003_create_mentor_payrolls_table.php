<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mentor_payrolls', function (Blueprint $table) {
            $table->id();
            $table->string('slip_code')->unique();
            $table->foreignId('mentor_id')->constrained('mentors')->cascadeOnDelete();
            $table->string('period_label');
            $table->unsignedInteger('total_sessions')->default(0);
            $table->unsignedBigInteger('rate_per_session')->default(75000);
            $table->unsignedBigInteger('base_amount')->default(0);
            $table->unsignedBigInteger('bonus_amount')->default(0);
            $table->unsignedBigInteger('deduction_amount')->default(0);
            $table->unsignedBigInteger('net_amount')->default(0);
            $table->string('bank_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('account_holder')->nullable();
            $table->string('status')->default('ready'); // ready, disbursed
            $table->timestamp('disbursed_at')->nullable();
            $table->string('disbursement_reference')->nullable();
            $table->foreignId('disbursed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mentor_payrolls');
    }
};