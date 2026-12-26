<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Empty for a normal message.
        Schema::table('messages', fn (Blueprint $table) => $table->string('spam_reason', 80)->nullable()->index());
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropIndex(['spam_reason']);
            $table->dropColumn('spam_reason');
        });
    }
};
