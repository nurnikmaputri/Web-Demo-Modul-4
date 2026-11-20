<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Media;
use App\Http\Resources\MediaResource;
use Illuminate\Support\Facades\DB;

class CollectionController extends Controller
{
    // Menambahkan media ke koleksi pengguna
    public function store(User $user, Media $media)
    {
        // Periksa apakah media sudah ada di koleksi
        if ($user->media()->where('media.id', $media->id)->exists()) {
            return response()->json([
                'message' => 'Media sudah ada di koleksi pengguna.'
            ], 409);
        }

        // Tambahkan media ke koleksi
        DB::transaction(function () use ($user, $media) {
            $user->media()->attach($media->id);
        });

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi.',
            'user_id' => $user->id,
            'media_id' => $media->id,
        ], 201);
    }

    // Menampilkan koleksi pengguna
    public function index(User $user)
    {
        $media = $user->media()->latest()->paginate(10);

        return MediaResource::collection($media);
    }

    // Menghapus media dari koleksi pengguna
    public function destroy(User $user, Media $media)
    {
        $removed = $user->media()->detach($media->id);

        if ($removed === 0) {
            return response()->json([
                'message' => 'Media tidak ditemukan dalam koleksi pengguna.'
            ], 404);
        }

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi.'
        ], 200);
    }
}
