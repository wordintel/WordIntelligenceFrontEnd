<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\ListingPhoto;
use App\Models\Category;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Http\Request;
use App\Services\ImageService;
use Illuminate\Support\Facades\{Log,Storage};

class AdminController extends Controller
{

    public function dashboard()
    {
        $stats = [
            'total_posts' => Listing::count(),
            'published_posts' => Listing::where('is_published', true)->count(),
            'total_categories' => Category::count(),
            'total_users' => User::count(),
            'total_comments' => Comment::count(),
            'recent_posts' => Listing::latest()->take(5)->get(),
            'recent_comments' => Comment::with(['user', 'listing'])->latest()->take(5)->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function posts()
    {
        $posts = Listing::with(['category', 'user'])
            ->latest()
            ->paginate(20);

        return view('admin.posts.index', compact('posts'));
    }

    public function createPost()
    {
        $categories = Category::all();
        return view('admin.posts.create', compact('categories'));
    }

    public function storePost(Request $request)
    {
       try {
               $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:150',
            'category_id' => 'required|exists:categories,id',
            'photo' => 'nullable|image|max:2048',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $post = Listing::create([
            'title' => $request->title,
            'slug' => \Str::slug($request->title),
            'description' => $request->description,
            'category_id' => $request->category_id,
            'user_id' => auth()->id(),
            'city' => $request->city,
            'is_published' => $request->is_published ?? false,
            'is_featured' => $request->is_featured ?? false,
            'published_at' => $request->is_published ? now() : null,
        ]);

               if ($request->hasFile('photo')) {
                 $file = $request->file('photo');
                 $filename = time() . '_' . str()->random(10) . '.' . $file->getClientOriginalExtension();

                 // Store original image
                 $path = $file->storeAs('listings', $filename, 'public');
                 // Optional: store a "thumbnail" as a copy of the same file
                 $thumbnailPath = 'listings/thumbnails/' . $filename;
               Storage::disk('public')->copy($path, $thumbnailPath);

               ListingPhoto::create([
                   'listing_id' => $post->id,
                   'path' => $path,
                   'thumbnail_path' => $thumbnailPath,
              ]);
         }

        return redirect()->route('admin.posts')->with('success', 'Post created successfully.');
       } catch (Exception $e) {
          Log::info("Post Created Error:", ["error"=>$e]);
       }
    }

    public function editPost($id)
    {
        $post = Listing::findOrFail($id);
        $categories = Category::all();
        return view('admin.posts.edit', compact('post', 'categories'));
    }

    public function updatePost(Request $request, $id)
    {
        $post = Listing::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:150',
            'category_id' => 'required|exists:categories,id',
            'photo' => 'nullable|image|max:2048',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $post->update([
            'title' => $request->title,
            'slug' => \Str::slug($request->title),
            'description' => $request->description,
            'category_id' => $request->category_id,
            'city' => $request->city,
            'is_published' => $request->is_published ?? $post->is_published,
            'is_featured' => $request->is_featured ?? $post->is_featured,
            'published_at' => $request->is_published && !$post->published_at ? now() : $post->published_at,
        ]);


        if ($request->hasFile('photo')) {
                 $file = $request->file('photo');
                 $filename = time() . '_' . str()->random(10) . '.' . $file->getClientOriginalExtension();

                $path = $file->storeAs('listings', $filename, 'public');
                $thumbnailPath = 'listings/thumbnails/' . $filename;
                Storage::disk('public')->copy($path, $thumbnailPath);

               ListingPhoto::where('listing_id', $post->id)->update([
                   'path' => $path,
                   'thumbnail_path' => $thumbnailPath,
              ]);
         }


        return redirect()->route('admin.posts')->with('success', 'Post updated successfully.');
    }

    public function deletePost($id)
    {
        $post = Listing::findOrFail($id);
        $post->delete();

        return redirect()->route('admin.posts')->with('success', 'Post deleted successfully.');
    }

    public function categories()
    {
        $categories = Category::withCount('listings')->latest()->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'description' => $request->description,
        ]);

        return redirect()->route('admin.categories')->with('success', 'Category created successfully.');
    }

    public function users()
    {
        $users = User::withCount(['listings', 'comments'])->latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }

    public function comments()
    {
        $comments = Comment::with(['user', 'listing'])->latest()->paginate(20);
        return view('admin.comments.index', compact('comments'));
    }

    public function deleteComment($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        return redirect()->route('admin.comments')->with('success', 'Comment deleted successfully.');
    }

    private function createThumbnail($path)
    {
        // You can use Intervention Image for this
        // This is a simplified version
        return $path; // In production, create actual thumbnail
    }
}
