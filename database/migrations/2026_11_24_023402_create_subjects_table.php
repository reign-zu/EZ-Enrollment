<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
<<<<<<< HEAD

            $table->string('subject_code')->unique();
            $table->string('subject_name');
            $table->text('description')->nullable();

=======
>>>>>>> main
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
<<<<<<< HEAD
};
=======
};
>>>>>>> main
