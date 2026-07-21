<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('membership_start_date')->nullable();
            $table->timestamp('membership_end_date')->nullable();
            $table->string('membership_type')->nullable();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'membership_start_date',
                'membership_end_date',
                'membership_type'
            ]);
        });
    }
}; 