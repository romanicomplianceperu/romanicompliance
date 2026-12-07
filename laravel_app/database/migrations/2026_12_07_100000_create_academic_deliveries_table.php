<?php

use App\Models\AcademicDelivery;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        AcademicDelivery::ensureTable();
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_deliveries');
    }
};
