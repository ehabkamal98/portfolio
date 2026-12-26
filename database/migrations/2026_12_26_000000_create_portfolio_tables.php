<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('kind', 20)->index();
            $table->string('role');
            $table->text('summary');
            $table->text('inside');
            $table->string('stack');
            $table->string('url')->nullable();
            $table->string('building', 20);
            $table->string('color', 7);
            $table->unsignedTinyInteger('plot_x');
            $table->unsignedTinyInteger('plot_z');
            $table->unsignedSmallInteger('sort')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->unique(['plot_x', 'plot_z']);
        });

        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('email', 190);
            $table->string('phone', 40)->nullable();
            $table->text('body');
            $table->timestamp('read_at')->nullable()->index();
            $table->timestamps();
        });

        // One row per action per day. No visitor data is kept.
        Schema::create('daily_counts', function (Blueprint $table) {
            $table->id();
            $table->date('day');
            $table->string('action', 20);
            $table->unsignedInteger('total')->default(0);
            $table->unique(['day', 'action']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_counts');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('projects');
    }
};
