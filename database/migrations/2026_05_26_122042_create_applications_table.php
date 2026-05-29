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
    Schema::create('applications', function (Blueprint $table) {

        $table->id();

        $table->foreignId('user_id')
              ->constrained()
              ->onDelete('cascade');

        $table->foreignId('offer_id')
              ->constrained()
              ->onDelete('cascade');

        $table->string('tracking_token')->unique();

        $table->enum('status', [
            'pending',
            'approved',
            'rejected',
            'failed',
            'completed'
        ])->default('pending');

        $table->enum('status_updated_by', [
            'admin',
            'vendor_postback'
        ])->nullable();

        $table->timestamps();

        $table->unique(['user_id', 'offer_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
