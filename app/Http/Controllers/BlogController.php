<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;


class BlogController extends Controller
{

    public function about() {
        return view("blog.about");
    }

    public function contact() {
        return view("blog.contact");
    }

    public function index(Request $request)
    {
        $query = Listing::where('is_published', true);
        $noPostsFound = false;

        if ($request->has('date')) {
            $selectedDate = $request->date;

            // Check if ANY posts exist for this specific day
            $exists = Listing::where('is_published', true)
                ->whereDate('created_at', $selectedDate)
                ->exists();

            if ($exists) {
                $query->whereDate('created_at', $selectedDate);
            } else {
                $noPostsFound = true;
            }
        }

        $lastId = Listing::max("id");

        $posts = $query->where("id", '!=', $lastId)->with('category', 'photo')->latest()->paginate(12);

        // Featured post logic
        $featuredPost = Listing::with("photo")->where('is_published', true)->latest()->first();

        $categories = Category::withCount(['listings' => function($q) {
            $q->where('is_published', true);
        }])->get();

        $mostRead = Listing::
        with('category', 'photo')
        ->where('is_published', true)
        ->orderBy('views_count', 'desc')
        ->limit(5)->get();

        return view('blog.index', compact('featuredPost', 'posts', 'categories', 'mostRead', 'noPostsFound'));
    }

    public function apiSearch(Request $request)
{
    $query = Listing::where('is_published', true);

    // Filter by Category slug or Name
    if ($request->has('category')) {
        $query->whereHas('category', function($q) use ($request) {
            $q->where('slug', $request->category)->orWhere('name', $request->category);
        });
    }
    // Otherwise filter by Search Text
    elseif ($request->has('q')) {
        $searchTerm = $request->q;
        $query->where(function($q) use ($searchTerm) {
            $q->where('title', 'LIKE', "%{$searchTerm}%")
              ->orWhere('description', 'LIKE', "%{$searchTerm}%");
        });
    }

    $posts = $query->latest()->get();

    // Map the data to match your JavaScript keys
    return response()->json($posts->map(function($post) {
        return [
            'title' => $post->title,
            'slug'  => $post->slug,
            'category' => strtoupper($post->category->name),
            'date'  => $post->created_at->format('M d, Y'),
            'excerpt' => Str::limit(strip_tags($post->description), 120),
            'read_time' => ceil(str_word_count(strip_tags($post->description)) / 200) . ' MIN READ',
            'image' => $post->photo ? Storage::url($post->photo->path) : asset('listing/blog1.jpg'),
        ];
    }));
}


    public function show($slug)
    {
    $post = Listing::where('slug', $slug)
    ->where('is_published', true)
    ->with('category', 'photo', 'comments.user', 'comments.replies.user')
    ->firstOrFail();

    // Increment view count
    $post->increment('views_count');

    $relatedPosts = Listing::where('category_id', $post->category_id)
    ->where('id', '!=', $post->id)
    ->where('is_published', true)
    ->with('category', 'photo')
    ->limit(4)
    ->get();

    return view('blog.show', compact('post', 'relatedPosts'));

    }

    public function search(Request $request)
    {
        $query = $request->get('q');

        $posts = Listing::where('is_published', true)
            ->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->with(['category', 'photo'])
            ->paginate(12);

        $categories = Category::withCount(['listings' => function($query) {
            $query->where('is_published', true);
        }])->get();

        $mostRead = Listing::with('category', 'photo')->where('is_published', true)
            ->orderBy('views_count', 'desc')
            ->limit(5)
            ->get();

        return view('blog.search', compact('posts', 'categories', 'mostRead', 'query'));
    }

   public function category($slug)
    {
    $category = Category::where('slug', $slug)->firstOrFail();

    $posts = Listing::published()
        ->where('category_id', $category->id)
        ->with(['category', 'photo'])
        ->orderBy('published_at', 'desc')
        ->paginate(12);

    $categories = Category::withCount(['listings' => function($query) {
        $query->published();
    }])->get();

    $mostRead = Listing::with('category', 'photo')->published()
        ->where('category_id', $category->id)
        ->orderBy('views_count', 'desc')
        ->limit(5)
        ->get();

    return view('blog.category', compact('category', 'posts', 'categories', 'mostRead'));
    }
}
