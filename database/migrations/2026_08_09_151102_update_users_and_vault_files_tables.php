<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('user');
            $table->unsignedBigInteger('storage_limit')->default(1073741824); // 1GB in bytes
        });

        Schema::table('vault_files', function (Blueprint $table) {
            $table->string('sha256_hash', 64)->nullable();
            $table->boolean('is_admin_deleted')->default(false);
            $table->text('admin_deletion_note')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'storage_limit']);
        });

        Schema::table('vault_files', function (Blueprint $table) {
            $table->dropColumn(['sha256_hash', 'is_admin_deleted', 'admin_deletion_note']);
        });
    }
};
