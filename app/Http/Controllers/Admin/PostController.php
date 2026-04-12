<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Services\TenantService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::with('categories', 'tags')->orderByDesc('created_at')->paginate(15);
        return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        return view('admin.posts.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $tenantId = app(TenantService::class)->getTenantId();
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', Rule::unique('posts')->where('tenant_id', $tenantId)],
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',
            'status' => 'required|in:draft,published',
            'featured_image' => 'nullable|image|max:2048',
            'is_pinned' => 'nullable|boolean',
            'pinned_order' => 'nullable|integer',
        ]);

        $validated['tenant_id'] = $tenantId;
        $validated['is_pinned'] = $request->boolean('is_pinned');

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('posts', 'public');
        }
        $validated['published_at'] = $request->status == 'published' ? now() : null;
        $validated['user_id'] = auth()->id();

        $post = Post::create($validated);
        $post->categories()->sync($request->input('category_ids', []));
        $post->tags()->sync($request->input('tag_ids', []));

        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }

    public function edit(Post $post)
    {
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        return view('admin.posts.edit', compact('post', 'categories', 'tags'));
    }

    public function update(Request $request, Post $post)
    {
        $tenantId = app(TenantService::class)->getTenantId();
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', Rule::unique('posts')->where('tenant_id', $tenantId)->ignore($post->id)],
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:categories,id',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',
            'status' => 'required|in:draft,published',
            'featured_image' => 'nullable|image|max:2048',
            'is_pinned' => 'nullable|boolean',
            'pinned_order' => 'nullable|integer',
        ]);

        $validated['is_pinned'] = $request->boolean('is_pinned');

        if ($request->hasFile('featured_image')) {
            if ($post->featured_image) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image')->store('posts', 'public');
        }
        $validated['published_at'] = $request->status == 'published' ? now() : null;

        $post->update($validated);
        $post->categories()->sync($request->input('category_ids', []));
        $post->tags()->sync($request->input('tag_ids', []));

        return redirect()->route('posts.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');
    }

    public function tinyUpload(Request $request)
    {
        $request->validate(['file' => 'required|image|max:4096']);
        $path = $request->file('file')->store('tinymce', 'public');
        return response()->json(['location' => Storage::disk('public')->url($path)]);
    }
}