<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class CollectionController extends Controller
{
    /** POST /api/users/{user}/collection/{media} — tambahkan media ke koleksi. */
    public function store(User $user, Media $media): JsonResponse
    {
        // Insert-or-ignore + unique composite key membuat attach aman dari request duplikat bersamaan.
        $inserted = DB::table('media_user')->insertOrIgnore([
            'user_id' => $user->id,
            'media_id' => $media->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($inserted === 0) {
            return response()->json([
                'message' => 'Media tersebut sudah ada di koleksi pengguna.',
                'error' => 'duplicate_collection_item',
            ], 409);
        }

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi pengguna.',
            'data' => new MediaResource($media),
        ], 201);
    }

    /** DELETE /api/users/{user}/collection/{media} — hapus media dari koleksi. */
    public function destroy(User $user, Media $media): JsonResponse
    {
        $deleted = $user->collection()->detach($media->id);

        if ($deleted === 0) {
            return response()->json([
                'message' => 'Media tidak ditemukan di koleksi pengguna.',
                'error' => 'collection_item_not_found',
            ], 404);
        }

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi pengguna.',
        ]);
    }
}
