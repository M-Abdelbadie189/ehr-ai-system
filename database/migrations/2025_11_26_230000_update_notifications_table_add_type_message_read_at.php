<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            // Add type column
            $table->string('type')->nullable()->after('title');
            
            // Add message column (we'll copy data from body)
            $table->text('message')->nullable()->after('type');
            
            // Add read_at column
            $table->timestamp('read_at')->nullable()->after('message');
        });
        
        // Copy data from body to message
        DB::statement('UPDATE notifications SET message = body WHERE message IS NULL');
        
        // Migrate existing data: convert is_read to read_at
        DB::statement('UPDATE notifications SET read_at = updated_at WHERE is_read = 1 AND read_at IS NULL');
        
        // Drop old columns
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropColumn(['body', 'is_read']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            // Add back body and is_read
            $table->text('body')->nullable()->after('title');
            $table->boolean('is_read')->default(false)->after('body');
        });
        
        // Copy data back
        DB::statement('UPDATE notifications SET body = message WHERE body IS NULL');
        DB::statement('UPDATE notifications SET is_read = 1 WHERE read_at IS NOT NULL');
        
        Schema::table('notifications', function (Blueprint $table) {
            // Drop new columns
            $table->dropColumn(['type', 'message', 'read_at']);
        });
    }
};

