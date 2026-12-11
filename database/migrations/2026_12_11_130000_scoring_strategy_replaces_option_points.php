<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Points no longer live on options: every correct option is worth 1,
     * and the quiz's scoring strategy decides what a wrong pick costs.
     */
    public function up(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->string('scoring_strategy')->default('no_penalty')->after('description');
        });

        Schema::table('options', function (Blueprint $table) {
            $table->dropColumn('points');
        });
    }

    public function down(): void
    {
        Schema::table('options', function (Blueprint $table) {
            $table->float('points', 10)->default(0);
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn('scoring_strategy');
        });
    }
};
