<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('visa_dossiers', function (Blueprint $table) {
            $table->string('passport_number')->nullable()->after('applicant_name');
        });
    }

    public function down(): void
    {
        Schema::table('visa_dossiers', function (Blueprint $table) {
            $table->dropColumn('passport_number');
        });
    }
};
