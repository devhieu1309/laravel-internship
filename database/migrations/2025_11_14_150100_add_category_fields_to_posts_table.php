<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->foreignId('post_category_id')->nullable()->after('id')->constrained('post_categories')->nullOnDelete();
            $table->string('slug')->nullable()->after('title');
            $table->string('thumbnail')->nullable()->after('author');
            $table->text('excerpt')->nullable()->after('content');
        });

        DB::table('posts')->orderBy('id')->chunk(100, function ($posts) {
            foreach ($posts as $post) {
                $slug = Str::slug($post->title) ?: 'post-' . $post->id;
                DB::table('posts')->where('id', $post->id)->update(['slug' => $slug]);
            }
        });

        Schema::table('posts', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropForeign(['post_category_id']);
            $table->dropColumn(['post_category_id', 'slug', 'thumbnail', 'excerpt']);
        });
    }
};

