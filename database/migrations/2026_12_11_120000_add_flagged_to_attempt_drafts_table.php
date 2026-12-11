<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Questions flagged for review: an array of question ids. Lives only in the draft;
     * it is not copied to the attempt on submit.
     */
    public function up(): void
    {
        Schema::table('attempt_drafts', function (Blueprint $table) {
            $table->json('flagged')->nullable()->after('answers');
        });
    }

    public function down(): void
    {
        Schema::table('attempt_drafts', function (Blueprint $table) {
            $table->dropColumn('flagged');
        });
    }
};
