<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerLivreApiRequest;
use App\Http\Resources\LivreResource;
use App\Models\Livre;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Throwable;

class LivreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $livres = Livre::query()
            ->with('auteur:id,nom')
            ->whereNull('date_lecture')
            ->latest('updated_at')
            ->paginate(10);

        return LivreResource::collection($livres);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EnregistrerLivreApiRequest $request)
    {
        $uploadDisk = (string) config('filesystems.uploads', 'public');
        $data = $request->safe()->except('image');
        $path = $request->file('image')?->store('livres', $uploadDisk);

        try {
            $livre = Livre::create([
                ...$data,
                'image_path' => $path,
            ]);
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk($uploadDisk)->delete($path);
            }
            throw $exception;
        }

        return (new LivreResource($livre->load('auteur:id,nom')))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Livre $livre): LivreResource
    {
        abort_if($livre->date_lecture !== null, 404);

        return new LivreResource($livre->load('auteur:id,nom'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EnregistrerLivreApiRequest $request, Livre $livre): LivreResource
    {
        $uploadDisk = (string) config('filesystems.uploads', 'public');
        $data = $request->safe()->except('image');
        $newPath = $request->file('image')?->store('livres', $uploadDisk);
        $oldPath = $livre->image_path;

        try {
            $livre->update([
                ...$data,
                ...($newPath ? ['image_path' => $newPath] : []),
            ]);
        } catch (Throwable $exception) {
            if ($newPath) {
                Storage::disk($uploadDisk)->delete($newPath);
            }
            throw $exception;
        }

        if ($newPath && $oldPath) {
            Storage::disk($uploadDisk)->delete($oldPath);
        }

        return new LivreResource($livre->load('auteur:id,nom'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Livre $livre)
    {
        $uploadDisk = (string) config('filesystems.uploads', 'public');
        Gate::authorize('delete', $livre);

        $imagePath = $livre->image_path;

        $livre->delete();

        if ($imagePath) {
            Storage::disk($uploadDisk)->delete($imagePath);
        }

        return response()->noContent();
    }
}
