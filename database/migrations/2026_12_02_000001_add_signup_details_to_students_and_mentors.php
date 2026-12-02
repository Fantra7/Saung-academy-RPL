<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('students', 'school_name')) {
            Schema::table('students', function (Blueprint $table) {
                $table->string('school_name')->nullable();
            });
        }

        if (! Schema::hasColumn('mentors', 'education')) {
            Schema::table('mentors', function (Blueprint $table) {
                $table->string('education')->nullable();
            });
        }

        Schema::table('guardians', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('students', 'school_name')) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropColumn('school_name');
            });
        }

        if (Schema::hasColumn('mentors', 'education')) {
            Schema::table('mentors', function (Blueprint $table) {
                $table->dropColumn('education');
            });
        }

        Schema::table('guardians', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable(false)->change();
        });
    }
};
