
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // Blog Categories
        Schema::create('blog_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('status')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Blog Tags
        Schema::create('blog_tags', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        // Blog and Tags pivot table
        Schema::create('blog_tag', function (Blueprint $table) {
            $table->foreignId('blog_id')
                ->constrained('blogs')
                ->cascadeOnDelete();

            $table->foreignId('tag_id')
                ->constrained('blog_tags')
                ->cascadeOnDelete();

            $table->primary(['blog_id', 'tag_id']);
        });

        // Add category relationship to blogs
        Schema::table('blogs', function (Blueprint $table) {
            $table->foreignId('blog_category_id')
                ->nullable()
                ->after('id')
                ->constrained('blog_categories')
                ->nullOnDelete();
        });

        // Migrate existing blog categories
        $blogs = DB::table('blogs')->get();

        foreach ($blogs as $blog) {

            // Old category string to new category table
            if (!empty($blog->category)) {

                $categoryName = trim($blog->category);

                $category = DB::table('blog_categories')
                    ->where('name', $categoryName)
                    ->first();

                if (!$category) {
                    $slug = Str::slug($categoryName);
                    $baseSlug = $slug;
                    $counter = 1;

                    while (DB::table('blog_categories')->where('slug', $slug)->exists()) {
                        $slug = $baseSlug . '-' . $counter++;
                    }

                    $categoryId = DB::table('blog_categories')->insertGetId([
                        'name' => $categoryName,
                        'slug' => $slug,
                        'status' => true,
                        'sort_order' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    $categoryId = $category->id;
                }

                DB::table('blogs')
                    ->where('id', $blog->id)
                    ->update(['blog_category_id' => $categoryId]);
            }

            // Old comma-separated tags to new tag relationship
            if (!empty($blog->tags)) {

                $tagNames = explode(',', $blog->tags);

                foreach ($tagNames as $tagName) {

                    $tagName = trim($tagName);

                    if ($tagName === '') {
                        continue;
                    }

                    $tag = DB::table('blog_tags')
                        ->where('name', $tagName)
                        ->first();

                    if (!$tag) {
                        $slug = Str::slug($tagName);
                        $baseSlug = $slug;
                        $counter = 1;

                        while (DB::table('blog_tags')->where('slug', $slug)->exists()) {
                            $slug = $baseSlug . '-' . $counter++;
                        }

                        $tagId = DB::table('blog_tags')->insertGetId([
                            'name' => $tagName,
                            'slug' => $slug,
                            'status' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        $tagId = $tag->id;
                    }

                    DB::table('blog_tag')->insertOrIgnore([
                        'blog_id' => $blog->id,
                        'tag_id' => $tagId,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_tag');

        Schema::table('blogs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('blog_category_id');
        });

        Schema::dropIfExists('blog_tags');
        Schema::dropIfExists('blog_categories');
    }
};
