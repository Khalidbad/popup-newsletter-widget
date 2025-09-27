<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('popups', function (Blueprint $table) {
        $table->id();
        $table->string('site_id')->unique(); // لكل موقع snippet خاص
        $table->string('title')->nullable();
        $table->text('message')->nullable();
        $table->string('button_text')->nullable();
        $table->string('color')->nullable();
        $table->integer('delay_seconds')->default(5);
        $table->boolean('show_on_exit')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('popups');
    }
};
