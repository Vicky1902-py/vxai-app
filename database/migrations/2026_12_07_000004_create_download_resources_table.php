<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('download_resources')) {
            Schema::create('download_resources', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique()->index();
                $table->string('category', 40)->default('source_code')->index();
                $table->string('version', 40)->nullable();
                $table->string('file_size', 40)->nullable();
                $table->string('file_path')->nullable();
                $table->string('external_url', 1000)->nullable();
                $table->string('demo_url', 1000)->nullable();
                $table->string('thumbnail_url', 1000)->nullable();
                $table->string('extract_password', 100)->nullable();
                $table->text('summary')->nullable();
                $table->longText('description')->nullable();
                $table->longText('playground_html')->nullable();
                $table->longText('playground_css')->nullable();
                $table->longText('playground_js')->nullable();
                $table->unsignedInteger('downloads_count')->default(0);
                $table->boolean('is_featured')->default(false)->index();
                $table->string('status', 20)->default('published')->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('download_resources');
    }
};
