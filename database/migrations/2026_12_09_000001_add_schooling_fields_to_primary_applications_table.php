<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('primary_applications', function (Blueprint $table) {
            $table->string('former_school')->nullable()->after('attendance_type');
            $table->string('previous_class', 50)->nullable()->after('former_school');
            $table->text('previous_term_results')->nullable()->after('previous_class');
        });
    }

    public function down(): void
    {
        Schema::table('primary_applications', function (Blueprint $table) {
            $table->dropColumn(['former_school', 'previous_class', 'previous_term_results']);
        });
    }
};