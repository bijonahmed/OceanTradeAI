<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Unauthenticated content endpoint for the public frontend pages
 * (about-us, white-paper, terms-conditions, faq, privacy-policy).
 *
 * The content lives in `posts`, grouped by `post_category`. The URL slug is
 * simply the slugified category name, e.g. "About Us" -> /api/public/pages/about-us.
 *
 * Deliberately has no auth middleware in the constructor — PostController
 * requires auth:api, so the marketing/legal pages could never use it.
 */
class PublicPageController extends Controller
{
    /**
     * Return one page: its category plus every published post underneath it.
     *
     * Content pages store their whole body HTML in a single post
     * (description_full); the FAQ page stores one post per question/answer.
     */
    public function getPage(Request $request, $slug)
    {
        $slug = Str::slug((string) $slug);

        $category = PostCategory::where('status', 1)
            ->get()
            ->first(function ($cat) use ($slug) {
                return Str::slug((string) $cat->name) === $slug;
            });

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Page not found.',
            ], 404);
        }

        $postModels = Post::where('categoryId', $category->id)
            ->where('status', 1)
            ->orderBy('id', 'asc')
            ->get();

        $updatedAt = $postModels->max('updated_at');

        $posts = $postModels->map(function (Post $post) {
            return [
                'id'         => $post->id,
                'name'       => $post->name,
                'slug'       => $post->slug,
                'question'   => $post->question,
                'answer'     => $post->answer,
                'content'    => $post->description_full,
                'created_at' => $post->created_at ? $post->created_at->format('Y-m-d') : null,
                'updated_at' => $post->updated_at ? $post->updated_at->format('m/d/Y') : null,
            ];
        })->values();

        return response()->json([
            'success' => true,
            'data'    => [
                'category' => [
                    'id'   => $category->id,
                    'name' => $category->name,
                    'slug' => Str::slug((string) $category->name),
                ],
                'posts'      => $posts,
                'updated_at' => $updatedAt ? $updatedAt->format('m/d/Y') : null,
            ],
        ]);
    }
}
