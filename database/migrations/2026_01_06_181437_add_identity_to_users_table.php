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
        Schema::table('rentals', function (Blueprint $table) {
            $table->string('identity_name')->after('user_id')->nullable();
            $table->string('whatsapp')->after('identity_name')->nullable();
            $table->text('address')->after('whatsapp')->nullable();
            $table->string('identity_photo')->after('address')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn(['identity_name', 'whatsapp', 'address', 'identity_photo']);
        });
    }
};