<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // single values: heading, paragraph, image, button text ...
        Schema::create('home_contents', function (Blueprint $t) {
            $t->id();
            $t->string('section', 60);
            $t->string('key', 60);
            $t->longText('value')->nullable();
            $t->timestamps();
            $t->unique(['section', 'key']);
        });

        // repeatable rows: slides, cards, counters, faqs, testimonials ...
        Schema::create('home_items', function (Blueprint $t) {
            $t->id();
            $t->string('section', 80)->index();   // e.g. "hero.slides"
            $t->string('title')->nullable();
            $t->string('subtitle')->nullable();
            $t->text('description')->nullable();
            $t->string('image')->nullable();
            $t->string('image_mobile')->nullable();
            $t->string('link')->nullable();
            $t->string('button_text')->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_items');
        Schema::dropIfExists('home_contents');
    }
};
