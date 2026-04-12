<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\TenantService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index()
    {
        $media = Media::orderByDesc('created_at')->paginate(15);
        return view('admin.media.index', compact('media'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // 10MB limit
        ]);

        $tenantId = app(TenantService::class)->getTenantId();
        $file = $request->file('file');

        $path = $file->store("tenants/{$tenantId}/media", 'public');

        Media::create([
            'tenant_id' => $tenantId, // Fallback if Global scope hasn't mapped it strictly during implicit create
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]);

        return redirect()->route('media.index')->with('success', 'File uploaded successfully.');
    }

    public function destroy($id)
    {
        $media = Media::findOrFail($id);

        if (Storage::disk('public')->exists($media->path)) {
            Storage::disk('public')->delete($media->path);
        }

        $media->delete();
        return redirect()->route('media.index')->with('success', 'File deleted successfully.');
    }
}