<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint; 
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        
        Schema::create('stock_entries', function (Blueprint $table) { 
            $table->id();
            $table->foreignId('supplier_id')->constrained();
            $table->string('product_name');
            $table->string('supplier');
            $table->integer('quantity');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('stock_entries');
    }
};