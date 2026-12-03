<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('konstruktor_profiles', function (Blueprint $t) {
            $t->foreignId('client_student_id')->nullable()->constrained('students')->nullOnDelete();
            $t->string('invite_token', 40)->nullable()->unique();
        });
        Schema::table('course_purchases', function (Blueprint $t) {
            $t->string('kind', 20)->default('konstruktor');
        });
    }

    public function down(): void
    {
        Schema::table('konstruktor_profiles', function (Blueprint $t) {
            $t->dropConstrainedForeignId('client_student_id');
            $t->dropColumn('invite_token');
        });
        Schema::table('course_purchases', fn (Blueprint $t) => $t->dropColumn('kind'));
    }
};
