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
        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('title');
            $table->foreignId('category_id')->nullable()->after('slug')->constrained()->nullOnDelete();
            $table->string('short_description')->nullable()->after('category_id');
            $table->date('project_date')->nullable()->after('thumbnail');
            $table->boolean('is_featured')->default(false)->after('project_date');
            $table->string('project_url')->nullable()->after('is_featured');
            $table->string('repository_url')->nullable()->after('project_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropUnique(['slug']);
            $table->dropColumn([
                'slug',
                'category_id',
                'short_description',
                'project_date',
                'is_featured',
                'project_url',
                'repository_url',
            ]);
        });
    }
};
