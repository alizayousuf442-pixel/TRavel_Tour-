<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Comment;

class BlogController extends Controller
{
    // Display all blogs
    public function index()
    {
        $blogs = Blog::latest()->paginate(6); // 6 per page
        return view('User.blog', compact('blogs'));
    }

    // Display all blogs
    public function admin()
    {
        $blogs = Blog::latest()->paginate(6); // 6 per page
        return view('admin.blogs.index', compact('blogs'));
    }
    // Show single blog
    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();
        $comments = $blog->comments()->latest()->get();
        return view('User.blog-details', compact('blog', 'comments'));
    }

    // Store a comment
    public function storeComment(Request $request, $blogId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'comment' => 'required|string',
            'website' => 'nullable|url',
        ]);

        Comment::create([
            'blog_id' => $blogId,
            'name' => $request->name,
            'email' => $request->email,
            'website' => $request->website,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Comment posted successfully!');
    }

    // Show form to create blog
    public function create()
    {
        return view('admin.blogs.create');
    }

    // Store new blog
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'slug' => 'required|string|unique:blogs,slug',
            'category' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'author_name' => 'required|string|max:255',
            'author_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Upload blog image
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('assets/img/blog'), $imageName);

        $authorImagePath = null;
        if ($request->hasFile('author_image')) {
            $authorImageName = 'author_' . time() . '.' . $request->author_image->extension();
            $request->author_image->move(public_path('assets/img/authors'), $authorImageName);
            $authorImagePath = 'assets/img/authors/' . $authorImageName;
        }

        Blog::create([
            'title' => $request->title,
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'slug' => $request->slug,
            'category' => $request->category,
            'image' => 'assets/img/blog/' . $imageName,
            'author_name' => $request->author_name,
            'author_image' => $authorImagePath,
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog created successfully!');
    }

    // Show form to edit blog
    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('admin.blogs.edit', compact('blog'));
    }

    // Update blog
    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'slug' => 'required|string|unique:blogs,slug,' . $id,
            'category' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'author_name' => 'required|string|max:255',
            'author_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Update blog image if uploaded
        if ($request->hasFile('image')) {
            if (file_exists(public_path($blog->image))) {
                unlink(public_path($blog->image));
            }
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('assets/img/blog'), $imageName);
            $blog->image = 'assets/img/blog/' . $imageName;
        }

        // Update author image if uploaded
        if ($request->hasFile('author_image')) {
            if ($blog->author_image && file_exists(public_path($blog->author_image))) {
                unlink(public_path($blog->author_image));
            }
            $authorImageName = 'author_' . time() . '.' . $request->author_image->extension();
            $request->author_image->move(public_path('assets/img/authors'), $authorImageName);
            $blog->author_image = 'assets/img/authors/' . $authorImageName;
        }

        $blog->update([
            'title' => $request->title,
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'slug' => $request->slug,
            'category' => $request->category,
            'author_name' => $request->author_name,
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog updated successfully!');
    }

    // Delete blog
    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        // Delete images
        if (file_exists(public_path($blog->image))) {
            unlink(public_path($blog->image));
        }
        if ($blog->author_image && file_exists(public_path($blog->author_image))) {
            unlink(public_path($blog->author_image));
        }

        $blog->delete();

        return redirect()->route('admin.blogs.index')->with('success', 'Blog deleted successfully!');
    }
}
