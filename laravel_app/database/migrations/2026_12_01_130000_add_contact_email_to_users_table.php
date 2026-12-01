<?php

use App\Http\Controllers\GuestEnrollController;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        GuestEnrollController::ensureContactEmailColumn();
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'contact_email')) {
            Schema::table('users', fn ($t) => $t->dropColumn('contact_email'));
        }
    }
};
