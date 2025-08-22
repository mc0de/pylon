<?php

use App\Models\Notification;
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
        Schema::create('webhook_conversations', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(Webhook::class)
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignIdFor(Notification::class)
                ->constrained()
                ->cascadeOnDelete();

            $table->smallInteger('http_status')->nullable();
            $table->string('exception_code')->nullable();
            $table->json('request_body')->nullable();
            $table->json('response_body')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('webhook_conversations');
    }
};
