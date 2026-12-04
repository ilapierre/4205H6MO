@csrf
<label for="titre">{{ __('interface.title') }}</label>
<input id="titre" name="titre" value="{{ old('titre', $livre?->titre) }}">
@error('titre') <p>{{ $message }}</p> @enderror

<label for="resume">{{ __('interface.summary') }}</label>
<textarea id="resume" name="resume">{{ old('resume', $livre?->resume) }}</textarea>
@error('resume') <p>{{ $message }}</p> @enderror

<label for="genre">{{ __('interface.genre_label') }}</label>
<input id="genre" name="genre" value="{{ old('genre', $livre?->genre) }}">
@error('genre') <p>{{ $message }}</p> @enderror

<label for="auteur_id">{{ __('interface.author') }}</label>
<input id="auteur_id" name="auteur_id" value="{{ old('auteur_id', $livre?->auteur_id) }}">
@error('auteur_id') <p>{{ $message }}</p> @enderror

<label for="image">{{ __('interface.cover') }}</label>
@if ($livre?->image_path)
    <img src="{{ Storage::disk(config('filesystems.uploads'))->url($livre->image_path) }}"
         alt="{{ $livre->titre }}">
@endif
<div>
    <input id="image" name="image" type="file"
        accept="image/jpeg,image/png,image/webp">
    @if ($livre?->image_path)
        <button type="submit" form="supprimer-image" title="{{ __('interface.delete_image') }}">🗑</button>
    @endif
</div>
@error('image') <p>{{ $message }}</p> @enderror

<button type="submit">{{ __('interface.save') }}</button>
