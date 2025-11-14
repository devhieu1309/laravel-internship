<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostCategoryRequest;
use App\Http\Requests\UpdatePostCategoryRequest;
use App\Models\PostCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = PostCategory::with('parent')->orderBy('depth')->orderBy('name');

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where('name', 'like', "%{$keyword}%");
        }

        $categories = $query->paginate(10)->withQueryString();

        $data = [
            'categories' => $categories,
            'categoryOptions' => $this->buildCategoryOptions(),
        ];

        if ($request->ajax()) {
            return view('admin.post_categories.partial', $data)->render();
        }

        return view('admin.post_categories.index', $data);
    }

    public function create()
    {
        $options = $this->buildCategoryOptions();
        return view('admin.post_categories.create', compact('options'));
    }

    public function store(StorePostCategoryRequest $request)
    {
        $data = $request->validated();

        $parent = null;
        if (!empty($data['parent_id'])) {
            $parent = PostCategory::findOrFail($data['parent_id']);
            if ($parent->depth >= 3) {
                return back()->withErrors(['parent_id' => 'Danh mục cha chỉ được tối đa 3 cấp.'])->withInput();
            }
            $data['depth'] = $parent->depth + 1;
        } else {
            $data['depth'] = 1;
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('post-categories', 'public');
        }

        PostCategory::create($data);

        return redirect()->route('admin.post-categories.index')->with('success', 'Thêm danh mục thành công.');
    }

    public function edit(PostCategory $postCategory)
    {
        $options = $this->buildCategoryOptions($postCategory->id);
        return view('admin.post_categories.edit', [
            'category' => $postCategory,
            'options' => $options,
        ]);
    }

    public function update(UpdatePostCategoryRequest $request, PostCategory $postCategory)
    {
        $data = $request->validated();

        if (!empty($data['parent_id'])) {
            $parent = PostCategory::findOrFail($data['parent_id']);
            if ($parent->depth >= 3) {
                return back()->withErrors(['parent_id' => 'Danh mục cha chỉ được tối đa 3 cấp.'])->withInput();
            }
            if ($parent->id === $postCategory->id) {
                return back()->withErrors(['parent_id' => 'Không thể chọn chính danh mục làm cha.'])->withInput();
            }
            $data['depth'] = $parent->depth + 1;
        } else {
            $data['depth'] = 1;
            $data['parent_id'] = null;
        }

        if ($request->hasFile('thumbnail')) {
            if ($postCategory->thumbnail) {
                Storage::disk('public')->delete($postCategory->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('post-categories', 'public');
        }

        $postCategory->update($data);

        return redirect()->route('admin.post-categories.index')->with('success', 'Cập nhật danh mục thành công.');
    }

    public function destroy(PostCategory $postCategory)
    {
        if ($postCategory->children()->exists()) {
            return back()->withErrors(['category' => 'Vui lòng xóa danh mục con trước khi xóa danh mục này.']);
        }

        if ($postCategory->posts()->exists()) {
            return back()->withErrors(['category' => 'Danh mục đang được sử dụng bởi bài viết, không thể xóa.']);
        }

        if ($postCategory->thumbnail) {
            Storage::disk('public')->delete($postCategory->thumbnail);
        }

        $postCategory->delete();

        return back()->with('success', 'Xóa danh mục thành công.');
    }

    private function buildCategoryOptions($ignoreId = null)
    {
        $categories = PostCategory::orderBy('depth')->orderBy('name')->get();

        $options = [];

        foreach ($categories as $category) {
            if ($ignoreId && ($category->id === $ignoreId || $this->isChildOf($category, $ignoreId))) {
                continue;
            }
            $prefix = str_repeat('— ', max(0, $category->depth - 1));
            $options[$category->id] = $prefix . $category->name;
        }

        return $options;
    }

    private function isChildOf(PostCategory $category, $parentId): bool
    {
        if (!$category->parent_id) {
            return false;
        }
        if ($category->parent_id == $parentId) {
            return true;
        }
        $parent = $category->parent;
        return $parent ? $this->isChildOf($parent, $parentId) : false;
    }
}

