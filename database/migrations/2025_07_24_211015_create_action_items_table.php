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
        Schema::create('action_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('meeting_id')->nullable()->constrained('meetings')->onDelete('cascade');
            $table->foreignId('committee_id')->nullable()->constrained('committees')->onDelete('set null');
            $table->enum('status', ['nouveau', 'en_cours', 'en_attente', 'terminé', 'annulé'])->default('nouveau');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->date('due_date')->nullable();
            $table->enum('priority', ['critique', 'élevée', 'moyenne', 'faible'])->default('moyenne');
            $table->integer('progress')->default(0);
            $table->integer('comments_count')->default(0);
            $table->integer('attachments_count')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('action_items');
    }
};
