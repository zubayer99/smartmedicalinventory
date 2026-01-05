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
        Schema::create('returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inventory_item_id')->constrained('inventory_items')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // The user who requested the return
            $table->integer('quantity');
            $table->string('reason'); // Defective, Expired, Not Ordered, etc.
            $table->text('comments')->nullable();
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->timestamp('action_date')->nullable(); // When it was approved/rejected
            $table->string('action_by')->nullable(); // Who approved/rejected
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('returns');
    }
};
