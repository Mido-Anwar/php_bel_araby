<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class BlogController extends Controller
{
    /**
     * Display a listing of the published blog posts.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        $title = 'المدونة';

        $posts = Post::select('id', 'title', 'slug','series_slug','series_order', 'created_at')
            ->with('image:id,mediable_id,mediable_type,file_path,alt_text')
            ->published()
            ->latest()
            ->paginate(Post::PER_PAGE);

        return view('blog.main', compact('posts', 'title'));
    }

    /**
     * Display the specified blog post.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\View\View
     */
    public function show(Post $post): View
    {
        abort_unless($post->is_published, 404);

        $title = $post->title;
        $post->load('image:id,mediable_id,mediable_type,file_path,alt_text');

        $seriesPosts = $post->series_slug
            ? Post::where('series_slug', $post->series_slug)
                ->published()
                ->orderBy('series_order')
                ->get(['id', 'title', 'slug', 'series_order'])
            : collect();

        return view('blog.show-post', compact(
            'post',
            'title',
            'seriesPosts'
        ));
    }
}
