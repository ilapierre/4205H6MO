@csrf
<label for="titre">Titre</label>
<input id="titre" name="titre" value="{{ old('titre', $livre?->titre) }}">
@error('titre') <p>{{ $message }}</p> @enderror

<label for="resume">Résumé</label>
<textarea id="resume" name="resume">{{ old('resume', $livre?->resume) }}</textarea>
@error('resume') <p>{{ $message }}</p> @enderror

<label for="genre">Genre</label>
<input id="genre" name="genre" value="{{ old('genre', $livre?->genre) }}">
@error('genre') <p>{{ $message }}</p> @enderror

<label for="auteur_id">Auteur</label>
<input id="auteur_id" name="auteur_id" value="{{ old('auteur_id', $livre?->auteur_id) }}">
@error('auteur_id') <p>{{ $message }}</p> @enderror

<label for="image">Couverture</label>
@if ($livre?->image_path)
    <img src="{{ Storage::disk('public')->url($livre->image_path) }}"
         alt="{{ $livre->titre }}">
@endif
<div>
    <input id="image" name="image" type="file"
        accept="image/jpeg,image/png,image/webp">
    @if ($livre?->image_path)
        <button type="submit" form="supprimer-image" title="Supprimer l'image">🗑</button>
    @endif
</div>
@error('image') <p>{{ $message }}</p> @enderror

<button type="submit">Enregistrer</button>
