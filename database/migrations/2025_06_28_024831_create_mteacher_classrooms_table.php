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
      Schema::create('mteacher_classrooms', function (Blueprint $table) {
    $table->uuid('classroom_id'); 
    $table->uuid('mteacher_id'); 
    $table->foreign('classroom_id')->references('id')->on('classrooms')->delete('cascade');
    $table->foreign('mteacher_id')->references('id')->on('mteachers')->delete('cascade');
    $table->primary(['classroom_id', 'mteacher_id']);
    $table->timestamps(); 
});

}

/**
 * Reverse the migrations.
 */
public function down(): void
{
    Schema::dropIfExists('mteacher_classrooms');
}
};
 



