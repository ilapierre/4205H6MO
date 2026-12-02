<?php

namespace App\Http\Controllers\Api;

use App\Enums\StatutLivre;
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
            ->with(['user:id,name', 'auteur:id,nom'])
            ->where('statut', '!=', StatutLivre::LU)
            ->latest('updated_at')
            ->paginate(10);

        return LivreResource::collection($livres);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EnregistrerLivreApiRequest $request)
    {
        $data = $request->safe()->except('image');
        $path = $request->file('image')?->store('livres', 'public');

        try {
            $livre = $request->user()->livres()->create([
                ...$data,
                'image_path' => $path,
                'statut' => StatutLivre::PROPOSE,
            ]);
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            throw $exception;
        }

        return (new LivreResource($livre->load(['user:id,name', 'auteur:id,nom'])))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Livre $livre): LivreResource
    {
        abort_if($livre->statut === StatutLivre::LU, 404);

        return new LivreResource($livre->load(['user:id,name', 'auteur:id,nom']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EnregistrerLivreApiRequest $request, Livre $livre): LivreResource
    {
        $data = $request->safe()->except('image');
        $newPath = $request->file('image')?->store('livres', 'public');
        $oldPath = $livre->image_path;

        try {
            $livre->update([
                ...$data,
                ...($newPath ? ['image_path' => $newPath] : []),
            ]);
        } catch (Throwable $exception) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }
            throw $exception;
        }

        if ($newPath && $oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return new LivreResource($livre->load(['user:id,name', 'auteur:id,nom']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Livre $livre)
    {
        Gate::authorize('delete', $livre);

        $imagePath = $livre->image_path;

        $livre->delete();

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return response()->noContent();
    }
}
