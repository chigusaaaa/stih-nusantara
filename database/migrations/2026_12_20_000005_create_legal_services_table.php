<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_services', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category', 30)->index();
            $table->text('summary');
            $table->longText('description');
            $table->text('requirements');
            $table->string('schedule', 160);
            $table->string('contact_info', 160);
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_services');
    }
};
