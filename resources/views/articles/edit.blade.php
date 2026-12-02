<x-layout>
    <x-slot name="title">Modifica il ricambio {{ $article->title }}</x-slot>

    <x-slot name="style">
        <style>
            body {
                background-color: antiquewhite;
            }
        </style>
    </x-slot>

    <div class="container">
        <div class="row">
            <div class="col-12">
                <h1>Modifica il ricambio: {{ $article->title }}</h1>

                @if (session('message'))
                    <div class="alert alert-success py-2 shadow my-4">
                        <p class="mb-0">{{ session('message') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <div class="alert alert-danger shadow my-4 py-2">
                            <p class="mb-0">{{ $error }}</p>
                        </div>
                    @endforeach
                @endif

                <form action="{{ route('articles.update', compact('article')) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">Nome ricambio</label>
                        <input name="title"
                            value="{{ old('title', $article->title) }}"
                            type="text"
                            class="form-control @error('title') is-invalid @enderror"
                            id="title">
                    </div>

                    <div class="mb-3">
                        <label for="author" class="form-label">Produttore / Autore</label>
                        <input name="author"
                            value="{{ old('author', $article->author) }}"
                            type="text"
                            class="form-control @error('author') is-invalid @enderror"
                            id="author">
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Descrizione tecnica</label>
                        <textarea name="content"
                            class="form-control @error('content') is-invalid @enderror"
                            placeholder="Specifiche tecniche, compatibilità stampanti, materiale..."
                            id="content"
                            cols="30"
                            rows="8">{{ old('content', $article->content) }}</textarea>
                    </div>

                    @if ($article->img)
                        <div class="mb-3">
                            <p class="form-label mb-1">Immagine attuale</p>
                            <img src="{{ asset('storage/' . $article->img) }}"
                                alt="{{ $article->title }}"
                                class="img-thumbnail"
                                style="max-height: 160px;">
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="img" class="form-label">Sostituisci immagine (opzionale)</label>
                        <input name="img"
                            type="file"
                            class="form-control @error('img') is-invalid @enderror"
                            id="img"
                            accept="image/*">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Modifica</button>
                        <a href="{{ route('articles.show', $article) }}" class="btn btn-outline-secondary">Annulla</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>