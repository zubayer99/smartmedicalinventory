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
        Schema::create('blood_donors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('age');
            $table->string('gender'); // Male, Female, Other
            $table->string('blood_group'); // A+, A-, etc.
            $table->string('contact');
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->date('last_donation_date')->nullable();
            $table->timestamps();
        });

        Schema::create('blood_bags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->nullable()->constrained('blood_donors')->onDelete('set null');
            $table->string('bag_number')->unique(); // Unique identifier
            $table->string('blood_group');
            $table->integer('volume')->default(450); // in ml
            $table->date('collection_date');
            $table->date('expiry_date');
            $table->string('status')->default('Available'); // Available, Reserved, Used, Expired
            $table->string('storage_location')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('blood_bags');
        Schema::dropIfExists('blood_donors');
    }
};
