<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_terms', function (Blueprint $table) {
            $table->id();
<<<<<<< HEAD

            $table->string('academic_year');
            $table->string('semester');

            $table->date('start_date');
            $table->date('end_date');

            $table->boolean('is_active')->default(false);

=======
>>>>>>> main
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_terms');
    }
<<<<<<< HEAD
};
=======
};
>>>>>>> main
