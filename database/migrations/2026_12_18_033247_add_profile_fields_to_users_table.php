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
            $table->string('surname')->nullable();
            $table->string('phone')->nullable();
            $table->string('type_document')->nullable();
            $table->string('n_document')->nullable();
            $table->string('address')->nullable();
            $table->string('avatar')->nullable();
            $table->enum('gender', ['M', 'F'])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'surname',
                'phone',
                'type_document',
                'n_document',
                'address',
                'avatar',
                'gender',
            ]);
        });
    }
};
