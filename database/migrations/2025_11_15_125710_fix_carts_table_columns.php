<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('carts', function (Blueprint $table) {
            // Add missing columns
            if (!Schema::hasColumn('carts', 'user_id')) {
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
            }
            
            if (!Schema::hasColumn('carts', 'book_id')) {
                $table->foreignId('book_id')->constrained()->onDelete('cascade');
            }
            
            if (!Schema::hasColumn('carts', 'quantity')) {
                $table->integer('quantity')->default(1);
            }
            
            // Add unique constraint to prevent duplicates
            $table->unique(['user_id', 'book_id']);
        });
    }

    public function down()
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'book_id']);
            $table->dropColumn(['user_id', 'book_id', 'quantity']);
        });
    }
};