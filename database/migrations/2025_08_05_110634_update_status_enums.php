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
        // Mettre à jour les statuts des participants
        Schema::table('meeting_participants', function (Blueprint $table) {
            // Supprimer l'ancienne colonne enum
            $table->dropColumn('status');
        });

        Schema::table('meeting_participants', function (Blueprint $table) {
            // Ajouter la nouvelle colonne enum avec plus de statuts
            $table->enum('status', ['pending', 'confirmed', 'declined', 'attended', 'absent'])->default('pending')->after('role');
        });

        // Mettre à jour les statuts des documents
        Schema::table('meeting_documents', function (Blueprint $table) {
            // Supprimer l'ancienne colonne enum
            $table->dropColumn('status');
        });

        Schema::table('meeting_documents', function (Blueprint $table) {
            // Ajouter la nouvelle colonne enum avec plus de statuts
            $table->enum('status', ['draft', 'in_review', 'approved', 'final'])->default('draft')->after('document_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revenir aux statuts originaux des participants
        Schema::table('meeting_participants', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('meeting_participants', function (Blueprint $table) {
            $table->enum('status', ['pending', 'confirmed', 'declined'])->default('pending')->after('role');
        });

        // Revenir aux statuts originaux des documents
        Schema::table('meeting_documents', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('meeting_documents', function (Blueprint $table) {
            $table->enum('status', ['draft', 'final'])->default('draft')->after('document_type');
        });
    }
};
