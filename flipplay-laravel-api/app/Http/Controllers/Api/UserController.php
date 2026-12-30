<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;

class UserController extends Controller
{
    /** GET /api/users/{user} — detail pengguna. */
    public function show(User $user): UserResource
    {
        return new UserResource($user->loadCount('collection'));
    }

    /** GET /api/users/{user}/collection — koleksi milik seorang pengguna. */
    public function collection(User $user): UserResource
    {
        return new UserResource($user->load(['collection' => fn ($query) => $query->orderBy('title')]));
    }
}
