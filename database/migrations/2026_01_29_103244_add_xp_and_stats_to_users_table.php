<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('xp')->default(0);

            $categories = ['history', 'art', 'geography', 'science', 'sports'];
            foreach ($categories as $cat) {
                $table->string('score_' . $cat)->default('0/0');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('xp');

            $categories = ['history', 'art', 'geography', 'science', 'sports'];

            foreach($categories as $cat) {
                $table->dropColumn('score_' . $cat);
            }
        });
    }
};
