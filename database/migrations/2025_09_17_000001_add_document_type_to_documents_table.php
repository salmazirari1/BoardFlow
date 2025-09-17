<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->string('document_type', 64)->nullable()->after('type');
            $table->index(['document_type']);
        });

        // Backfill heuristique simple
        DB::table('documents')->orderBy('id')->chunk(500, function ($rows) {
            foreach ($rows as $row) {
                $name = mb_strtolower((string)($row->name ?? ''));
                $type = null;
                if (str_contains($name, 'pv') || str_contains($name, 'procès') || str_contains($name, 'proces') || str_contains($name, 'verbaux')) {
                    $type = 'pv';
                } elseif (str_contains($name, 'réglementaire') || str_contains($name, 'reglementaire') || str_contains($name, 'conformité') || str_contains($name, 'conformite') || str_contains($name, 'charte') || str_contains($name, 'procédure') || str_contains($name, 'procedure') || str_contains($name, 'gouvernance')) {
                    $type = 'outil_gouvernance';
                } else {
                    $type = 'dossier_comite';
                }
                DB::table('documents')->where('id', $row->id)->update(['document_type' => $type]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropIndex(['document_type']);
            $table->dropColumn('document_type');
        });
    }
};
