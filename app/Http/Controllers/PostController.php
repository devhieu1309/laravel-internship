<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with('category');

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where('title', 'like', "%{$keyword}%"); 
        }

        if ($request->filled('category_id')) {
            $query->where('post_category_id', $request->category_id);
        }

        $posts = $query->orderByDesc('id')->paginate(5)->withQueryString();

        $data = [
            'posts' => $posts,
            'categories' => $this->categoryOptions(),
        ];

        // Nếu là AJAX request, trả về partial view
        if ($request->ajax()) {
            return view('admin.posts.partial', $data)->render();
        }

        return view('admin.posts.index', $data);
    }

    public function create()
    {
        $categories = $this->categoryOptions();
        return view('admin.posts.create', compact('categories'));
    }

    public function store(StorePostRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('posts', 'public');
        }

        Post::create($data);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Thêm bài viết thành công!');
    }

    public function edit(Post $post)
    {
        $categories = $this->categoryOptions($post->id);
        return view('admin.posts.edit', compact('post', 'categories'));
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        $data = $request->validated();

        if ($request->hasFile('thumbnail')) {
            if ($post->thumbnail) {
                Storage::disk('public')->delete($post->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('posts', 'public');
        } else {
            unset($data['thumbnail']);
        }

        $post->update($data);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Cập nhật bài viết thành công!');
    }

    public function destroy(Post $post)
    {
        if ($post->thumbnail) {
            Storage::disk('public')->delete($post->thumbnail);
        }
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Xóa bài viết thành công!');
    }

    private function categoryOptions()
    {
        return PostCategory::orderBy('depth')
            ->orderBy('name')
            ->get()
            ->map(function ($category) {
                $prefix = str_repeat('— ', max(0, $category->depth - 1));
                $category->display_name = $prefix . $category->name;
                return $category;
            });
    }
}
