<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->uuid('uuid')->unique()->after('id');
            $table->string('phone', 20)->nullable()->after('email');
            $table->string('avatar')->nullable()->after('phone');
            $table->text('bio')->nullable()->after('avatar');
            $table->enum('role', ['buyer', 'seller', 'admin'])->default('buyer')->after('bio');
            $table->boolean('is_active')->default(true)->after('role');
            $table->string('fcm_token')->nullable()->after('is_active');
            $table->timestamp('last_login_at')->nullable()->after('fcm_token');
            $table->softDeletes();

            $table->index(['email', 'is_active']);
            $table->index(['role', 'is_active']);
            $table->index(['created_at']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'uuid', 'phone', 'avatar', 'bio', 'role',
                'is_active', 'fcm_token', 'last_login_at', 'deleted_at',
            ]);
        });
    }
};
