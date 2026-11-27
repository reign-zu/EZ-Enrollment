
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->string('subject_code', 50)->unique();
            $table->string('subject_name');
            $table->text('description')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropUnique(['subject_code']);
            $table->dropColumn([
                'subject_code',
                'subject_name',
                'description',
            ]);
        });
    }
};
