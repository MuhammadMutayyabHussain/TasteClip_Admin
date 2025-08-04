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
        Schema::create('admins', function (Blueprint $table) {
            $table->id();  // Auto-incrementing UNSIGNED BIGINT for `id`// `role_id` is nullable, foreign key to roles table (if exists)
            $table->string('first_name', 191);  // `first_name` column, NOT NULL
            $table->string('last_name', 191);  // `last_name` column, NOT NULL
            $table->string('image', 191)->nullable();  // `image` column, can be NULL
            $table->string('username', 191);  // `username` column, NOT NULL
            $table->string('email', 191);  // `email` column, NOT NULL
            $table->string('password', 191);  // `password` column, NOT NULL
            $table->tinyInteger('status')->default(1);  // `status` column, default value of 1
            $table->timestamps(0);  // Automatically creates `created_at` and `updated_at` columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
