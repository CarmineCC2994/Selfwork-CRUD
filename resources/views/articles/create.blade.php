<x-layout title="Aggiungi ricambio 3D">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h1 class="h3 mb-4">Nuovo ricambio per stampa 3D</h1>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="title" class="form-label">Nome ricambio</label>
                        <input type="text"
                            class="form-control @error('title') is-invalid @enderror"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            placeholder="Es. Ugello Ottone 0.4mm MK8">
                    </div>

                    <div class="mb-3">
                        <label for="author" class="form-label">Produttore / Autore</label>
                        <input type="text"
                            class="form-control @error('author') is-invalid @enderror"
                            id="author"
                            name="author"
                            value="{{ old('author') }}"
                            placeholder="Es. E3D / Prusa / Custom">
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Descrizione tecnica</label>
                        <textarea class="form-control @error('content') is-invalid @enderror"
                            id="content"
                            name="content"
                            rows="5"
                            placeholder="Specifiche, compatibilità stampanti, materiale...">{{ old('content') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="img" class="form-label">Immagine ricambio (opzionale)</label>
                        <input type="file"
                            class="form-control @error('img') is-invalid @enderror"
                            id="img"
                            name="img"
                            accept="image/*">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Salva ricambio</button>
                        <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary">Annulla</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>