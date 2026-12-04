<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnregistrerLivreRequest;
use App\Models\Livre;
use App\Models\Auteur;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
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

        return view('livres.index', compact('livres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        Gate::authorize('create', Livre::class);

        return view('livres.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EnregistrerLivreRequest $request): RedirectResponse
    {
        $uploadDisk = (string) config('filesystems.uploads', 'public');
        Gate::authorize('create', Livre::class);

        $auteur = Auteur::query()->firstOrFail();

        $data = $request->safe()->except('image');
        $path = $request->file('image')?->store('livres', $uploadDisk);

        try {
            $livre = Livre::create([
                ...$data,
                'image_path' => $path,
                'auteur_id' => $auteur->id,
            ]);
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk($uploadDisk)->delete($path);
            }
            throw $exception;
        }

        return redirect()->route('livres.show', $livre)
            ->with('status', __('interface.book_created'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Livre $livre): View
    {
        /* NOTE: Ce ne sera jamais le cas puisque `created_at`
         * est généré dès la création du livre. */
        abort_if($livre->created_at === null, 404);

        return view('livres.show', [
            'livre' => $livre->load('auteur', 'commentaires.user'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Livre $livre): View
    {
        Gate::authorize('update', $livre);

        return view('livres.edit', compact('livre'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EnregistrerLivreRequest $request, Livre $livre): RedirectResponse
    {
        $uploadDisk = (string) config('filesystems.uploads', 'public');
        Gate::authorize('update', $livre);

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

        return redirect()->route('livres.show', $livre)
            ->with('status', __('interface.book_updated'));
    }

    /**
     * Remove only the image of the specified resource.
     */
    public function destroyImage(Livre $livre): RedirectResponse
    {
        $uploadDisk = (string) config('filesystems.uploads', 'public');
        Gate::authorize('update', $livre);

        $imagePath = $livre->image_path;

        $livre->update(['image_path' => null]);

        if ($imagePath) {
            Storage::disk($uploadDisk)->delete($imagePath);
        }

        return redirect()->route('livres.edit', $livre)
            ->with('status', __('interface.image_deleted'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Livre $livre): RedirectResponse
    {
        $uploadDisk = (string) config('filesystems.uploads', 'public');
        Gate::authorize('delete', $livre);

        $imagePath = $livre->image_path;

        $livre->delete();

        if ($imagePath) {
            Storage::disk($uploadDisk)->delete($imagePath);
        }

        return redirect()->route('livres.index')
            ->with('status', __('interface.book_deleted'));
    }
}
