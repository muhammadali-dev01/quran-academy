<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            $table->renameColumn('zoom_meeting_id', 'meeting_id');
            $table->renameColumn('zoom_link', 'meeting_link');
            $table->string('platform')->default('google_meet')->after('ended_at');
        });
    }

    public function down(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            $table->renameColumn('meeting_id', 'zoom_meeting_id');
            $table->renameColumn('meeting_link', 'zoom_link');
            $table->dropColumn('platform');
        });
    }
};