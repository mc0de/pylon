<?php

use App\Models\Webhook;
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
        Schema::create('webhook_secrets', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Webhook::class)->constrained()->cascadeOnDelete();
            $table->string('key', 38)->unique();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('webhook_secrets');
    }
};
