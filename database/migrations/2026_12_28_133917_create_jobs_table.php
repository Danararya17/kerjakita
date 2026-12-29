
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_listings', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('company');
            $table->string('location');
            $table->string('category');
            $table->string('employment_type');
            $table->string('experience_level');

            $table->unsignedInteger('salary_min')->nullable();
            $table->unsignedInteger('salary_max')->nullable();

            $table->text('description');
            $table->longText('requirements')->nullable();

            $table->date('deadline')->nullable();
            $table->string('status')->default('active');

            $table->timestamps();

            $table->index('status');
            $table->index('location');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_listings');
    }
};
