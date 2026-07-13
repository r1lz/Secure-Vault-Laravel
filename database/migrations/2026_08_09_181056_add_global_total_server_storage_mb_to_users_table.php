<?php

use App\Models\User;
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
        Schema::table('users', function (Blueprint $table) {
            // Stores the total server storage limit in MB (admin-configurable, default 10GB)
            $table->integer('global_total_server_storage_mb')->default(10240)->after('global_max_upload_mb');
        });

        // Fix existing data: reset all user storage limits to fit within 10GB total.
        // Admin gets 5GB, regular users get 1GB each.
        $adminBytes  = 5120 * 1048576;  // 5GB
        $userBytes   = 1024 * 1048576;  // 1GB

        User::where('role', 'admin')->update(['storage_limit' => $adminBytes]);
        User::where('role', 'user')->update(['storage_limit' => $userBytes]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('global_total_server_storage_mb');
        });
    }
};
