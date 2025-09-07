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
        Schema::table('documents', function (Blueprint $table) {
            if (!Schema::hasColumn('documents', 'size')) {
                $table->unsignedBigInteger('size')->default(0)->after('type');
            }
            if (!Schema::hasColumn('documents', 'status')) {
                $table->string('status')->default('draft')->after('size');
            }
            if (!Schema::hasColumn('documents', 'version')) {
                $table->string('version')->default('1.0')->after('status');
            }
            if (!Schema::hasColumn('documents', 'author')) {
                $table->string('author')->nullable()->after('version');
            }
            if (!Schema::hasColumn('documents', 'description')) {
                $table->text('description')->nullable()->after('author');
            }
            if (!Schema::hasColumn('documents', 'tags')) {
                $table->json('tags')->nullable()->after('description');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn(['size', 'status', 'version', 'author', 'description', 'tags']);
        });
    }
};
