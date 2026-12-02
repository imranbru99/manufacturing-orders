<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('make_orders', function (Blueprint $table) {
            $table->id();
            $table->string('item');
            $table->unsignedInteger('qty')->default(0);
            $table->date('due_on')->nullable();
            $table->boolean('released')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('make_orders');
    }
};
