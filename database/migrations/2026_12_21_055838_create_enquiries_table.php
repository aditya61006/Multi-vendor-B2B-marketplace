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
        Schema::create('enquiries', function (Blueprint $table) {
            $table->id();

            $table->foreignId('buyer_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('product_id')
                ->constrained()
                ->restrictOnDelete();

            $table->decimal('quantity', 12, 2);

            $table->string('unit');

            $table->text('message');

            $table->string('contact_name');
            $table->string('contact_email');
            $table->string('contact_phone');

            $table->enum('status', [
                'new',
                'viewed',
                'responded',
                'closed'
            ])->default('new');

            $table->timestamps();

            $table->index(['buyer_id', 'status']);
            $table->index(['product_id', 'status']);
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
