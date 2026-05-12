<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('items', function (Blueprint $table) {
        $table->integer('price')->nullable();
        $table->integer('purchase_price')->nullable();
        $table->string('unit')->nullable();
        $table->string('size')->nullable();
        $table->integer('min_stock')->nullable();
        $table->string('location')->nullable();
        $table->text('description')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            //
        });
    }
};
