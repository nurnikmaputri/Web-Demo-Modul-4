<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;

class MediaController extends Controller
{
    // Menampilkan semua media dan fitur pencarian
    public function index(Request $request)
    {
        $query = Media::query();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $media = $query->latest()->paginate(10);

        return MediaResource::collection($media);
    }

    // Menambahkan media baru beserta gambar
    public function store(StoreMediaRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('media', 'public');
        }

        $media = Media::create($data);

        return (new MediaResource($media))
            ->response()
            ->setStatusCode(201);
    }

    // Menampilkan detail media
    public function show(Media $media)
    {
        $media->load('users');

        return new MediaResource($media);
    }

   public function update(UpdateMediaRequest $request, Media $media)
{
    $data = $request->validated();

    if ($request->hasFile('image')) {

        // Hapus gambar lama jika tersedia
        if ($media->image) {
            Storage::disk('public')->delete($media->image);
        }

        // Simpan gambar baru
        $data['image'] = $request->file('image')
            ->store('media', 'public');
    }

    $media->update($data);

    return new MediaResource($media);
}

    // Menghapus media
    public function destroy(Media $media)
    {
        if ($media->image) {
            Storage::disk('public')->delete($media->image);
        }

        $media->delete();

        return response()->json([
            'message' => 'Media berhasil dihapus.'
        ], 200);
    }
}
