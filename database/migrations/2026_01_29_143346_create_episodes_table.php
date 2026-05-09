<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
{
    Schema::create('episodes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('movie_id')->constrained()->onDelete('cascade'); // ភ្ជាប់ទៅរឿង
        $table->string('episode_number'); // លេខភាគ (ឧ. EP1, EP2)
        $table->string('title')->nullable(); // ចំណងជើងភាគ (ឧ. The Beginning)
        $table->text('video_url'); // Link YouTube/Embed
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('episodes');
    }
};
