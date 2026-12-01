<?php

use App\Models\CourseSurvey;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        CourseSurvey::ensureTable();
    }

    public function down(): void
    {
        Schema::dropIfExists('course_surveys');
    }
};
