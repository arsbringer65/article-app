<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->nullable();
            $table->string('nickname')->nullable();
            $table->string('auth_id')->nullable();
            $table->string('auth_token')->nullable();
            $table->string('auth_refresh_token')->nullable();
            $table->string('auth_type')->nullable();
            $table->string('avatar')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('name');
            $table->dropColumn('nickname');
            $table->dropColumn('auth_id');
            $table->dropColumn('auth_token');
            $table->dropColumn('auth_refresh_token');
            $table->dropColumn('auth_type');
            $table->dropColumn('avatar');
        });
    }
};
