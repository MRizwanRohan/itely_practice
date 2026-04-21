<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_id')->constrained('forms')->cascadeOnDelete();
            $table->string('label');
            $table->string('name');
            $table->enum('type', ['text', 'email', 'number', 'select', 'radio', 'checkbox', 'file', 'textarea']);
            $table->string('placeholder')->nullable();
            $table->unsignedTinyInteger('column_span')->default(12);
            $table->boolean('is_required')->default(false);
            $table->unsignedInteger('order_index')->default(0);
            $table->json('options')->nullable();
            $table->text('validation_rules')->nullable();
            $table->timestamps();

            $table->unique(['form_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_fields');
    }
};
