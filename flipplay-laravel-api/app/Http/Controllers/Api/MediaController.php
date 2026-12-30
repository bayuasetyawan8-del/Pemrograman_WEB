<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    /** GET /api/media — daftar media dan filter judul/jenis/genre. */
    public function index(Request $request)
    {
        $media = Media::query()
            ->withCount('users')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $keyword = $request->string('search')->trim()->toString();
                $query->where('title', 'like', '%'.$keyword.'%');
            })
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->input('type')))
            ->when($request->filled('genre'), fn ($query) => $query->where('genre', 'like', '%'.$request->input('genre').'%'))
            ->orderBy('title')
            ->paginate(min(max((int) $request->input('per_page', 10), 1), 100))
            ->withQueryString();

        return MediaResource::collection($media);
    }

    /** POST /api/media — tambah media baru. */
    public function store(StoreMediaRequest $request): JsonResponse
    {
        $data = $request->safe()->except('thumbnail');

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $media = Media::create($data);

        return response()->json([
            'message' => 'Media berhasil ditambahkan.',
            'data' => new MediaResource($media),
        ], 201);
    }

    /** GET /api/media/{media} — detail media beserta pengguna yang menyimpannya. */
    public function show(Request $request, Media $media): MediaResource
    {
        // Daftar pengguna (berisi email) hanya ditampilkan di Creator Studio.
        if ($request->is('api/creator/*')) {
            $media->load('users');
        }

        return new MediaResource($media->loadCount('users'));
    }

    /** PUT/PATCH /api/media/{media} — ubah data media. */
    public function update(UpdateMediaRequest $request, Media $media): JsonResponse
    {
        $data = $request->safe()->except('thumbnail');

        // Bersihkan atribut yang tidak relevan saat jenis media diganti.
        if (($data['type'] ?? null) === 'video') {
            $data['reading_type'] = null;
            $data['total_pages'] = null;
            $data['volume'] = null;
        } elseif (($data['type'] ?? null) === 'digital_reading') {
            $data['category'] = null;
            $data['duration'] = null;
            $data['resolution'] = null;
        }

        $oldPath = $media->thumbnail_path;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $media->update($data);

        if (isset($data['thumbnail_path']) && $oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return response()->json([
            'message' => 'Media berhasil diperbarui.',
            'data' => new MediaResource($media->fresh()->load('users')),
        ]);
    }

    /** DELETE /api/media/{media} — hapus media. Relasi pivot ikut terhapus oleh FK cascade. */
    public function destroy(Media $media): JsonResponse
    {
        $path = $media->thumbnail_path;
        $media->delete();

        if ($path) {
            Storage::disk('public')->delete($path);
        }

        return response()->json(null, 204);
    }
}
