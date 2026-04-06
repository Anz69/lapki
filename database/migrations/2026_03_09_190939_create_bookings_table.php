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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->dateTime('start_at');
            $table->unsignedSmallInteger('duration_minutes')->default(120);
            $table->string('status')->default('new');
            $table->string('nail_shape');
            $table->string('design_type');
            $table->text('design_description')->nullable();
            $table->string('contact_name');
            $table->string('contact_phone');
            $table->string('contact_telegram')->nullable();
            $table->text('comment')->nullable();
            $table->json('design_photos')->nullable();
            $table->text('admin_note')->nullable();
            $table->timestamps();

            $table->index(['start_at', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
