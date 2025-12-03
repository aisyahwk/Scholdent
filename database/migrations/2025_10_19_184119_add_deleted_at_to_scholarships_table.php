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
    Schema::table('scholarships', function (Blueprint $table) {
        if (!Schema::hasColumn('scholarships', 'deleted_at')) {
            $table->softDeletes();
        }
    });
}


public function down()
{
    Schema::table('scholarships', function (Blueprint $table) {
        $table->dropSoftDeletes();
    });
}

};
