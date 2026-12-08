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
//         Schema::create('library', function (Blueprint $table) {
//         $table->id();
//         $table->foreignId('user_id')->constrained()->cascadeOnDelete();
//         $table->string('title');
//         $table->string('type')->default('text');      // text | image | prompt
//         $table->timestamps();
//         $table->timestamp('deleted_at')->nullable();

      
//         $table->index(['user_id', 'created_at']);
// });
        Schema::create('library_items', function (Blueprint $table) {
        $table->id();
        //$table->foreignId('library_id')->constrained('library')->cascadeOnDelete();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->string('title');
        $table->string('type')->default('text');   
        $table->longText('content')->nullable();
        $table->string('attachment')->nullable();           // stored image path, never base64
        $table->string('mime_type')->nullable();
        $table->unsignedBigInteger('size')->nullable();
        $table->string('model')->nullable();
        $table->text('notes')->nullable();
        $table->timestamps();
        $table->timestamp('deleted_at')->nullable();
        $table->index(['user_id', 'created_at']);

       // $table->unique(['library_id']);    // same message can't be saved twice
        
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //Schema::dropIfExists('library_items');
        Schema::dropIfExists('library');
    }
};
