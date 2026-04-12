<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\TenantService;
use Illuminate\Support\Facades\Cache;

class PostController extends Controller
{
    protected TenantService $tenantService;

    public function __construct(TenantService $tenantService)
    {
        $this->tenantService = $tenantService;
    }

    public function index()
    {
        return Post::published()->with(['categories:id,name,slug', 'tags:id,name,slug', 'user:id,name'])->paginate(10);
    }

    public function show($slug)
    {
        $post = Post::where('slug', $slug)->published()->with(['categories:id,name,slug', 'tags:id,name,slug', 'user:id,name'])->firstOrFail();

        // Atomic & Clean view increment
        $post->increment('views');

        return response()->json($post);
    }

    public function popular()
    {
        $tenantId = $this->tenantService->getTenantId();

        return Cache::remember("tenant:{$tenantId}:popular_posts", 3600, function () {
            return Post::published()->popular()->take(5)->get();
        });
    }

    public function pinned()
    {
        $tenantId = $this->tenantService->getTenantId();

        // Caching pinned posts per tenant basis
        return Cache::remember("tenant:{$tenantId}:pinned_posts", 3600, function () {
            return Post::published()->pinned()->get();
        });
    }
}