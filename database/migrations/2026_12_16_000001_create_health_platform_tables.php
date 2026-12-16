<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('is_admin')->default(false)->after('password');
        });

        Schema::create('regions', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type', 24);
            $table->string('code', 12)->nullable()->unique();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('kind', 24)->default('article');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('data_sources', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('url', 2048);
            $table->text('description')->nullable();
            $table->string('license')->nullable();
            $table->date('checked_at')->nullable();
            $table->timestamps();
        });

        Schema::create('datasets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('data_source_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->boolean('is_simulated')->default(false);
            $table->string('status', 24)->default('draft');
            $table->timestamps();
        });

        Schema::create('indicators', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('dataset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('definition');
            $table->string('unit', 80);
            $table->string('aggregation', 24)->default('sum');
            $table->timestamps();
        });

        Schema::create('articles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('excerpt', 500)->nullable();
            $table->longText('body');
            $table->string('cover_image_url', 2048)->nullable();
            $table->string('status', 24)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'published_at']);
        });

        Schema::create('import_histories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('dataset_id')->nullable()->constrained()->nullOnDelete();
            $table->string('filename');
            $table->string('file_path')->nullable();
            $table->string('status', 24)->default('processing');
            $table->unsignedInteger('rows_total')->default(0);
            $table->unsignedInteger('rows_imported')->default(0);
            $table->unsignedInteger('rows_failed')->default(0);
            $table->json('errors')->nullable();
            $table->timestamps();
        });

        Schema::create('indicator_values', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('dataset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('indicator_id')->constrained()->cascadeOnDelete();
            $table->foreignId('region_id')->constrained()->restrictOnDelete();
            $table->foreignId('data_source_id')->constrained()->restrictOnDelete();
            $table->foreignId('import_history_id')->nullable()->constrained()->nullOnDelete();
            $table->date('period_start');
            $table->date('period_end');
            $table->decimal('value', 18, 4);
            $table->string('unit', 80);
            $table->text('definition');
            $table->string('verification_status', 24)->default('unverified');
            $table->timestamps();
            $table->index(['period_start', 'region_id', 'indicator_id']);
        });

        Schema::create('feedbacks', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120)->nullable();
            $table->string('email', 254)->nullable();
            $table->string('subject', 180);
            $table->text('message');
            $table->string('status', 24)->default('new');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedbacks');
        Schema::dropIfExists('indicator_values');
        Schema::dropIfExists('import_histories');
        Schema::dropIfExists('articles');
        Schema::dropIfExists('indicators');
        Schema::dropIfExists('datasets');
        Schema::dropIfExists('data_sources');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('regions');
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('is_admin');
        });
    }
};
