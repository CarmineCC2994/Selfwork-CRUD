<x-layout :title="$article->title . ' - 3D Spare Parts'">
    <div class="container py-4">
        @if (session('message'))
            <div class="alert alert-success py-2 shadow my-4">
                <p class="mb-0">{{ session('message') }}</p>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success py-2 shadow my-4">
                <p class="mb-0">{{ session('success') }}</p>
            </div>
        @endif

        <div class="mb-3">
            <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary btn-sm">
                &larr; Torna al catalogo ricambi
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="row g-0">
                @if ($article->img)
                    <div class="col-md-5">
                        <img src="{{ asset('storage/' . $article->img) }}"
                            class="img-fluid rounded-start w-100 h-100"
                            alt="{{ $article->title }}"
                            style="max-height: 420px; object-fit: cover;">
                    </div>
                @endif

                <div class="{{ $article->img ? 'col-md-7' : 'col-12' }}">
                    <div class="card-body p-4 d-flex flex-column h-100">
                        <h1 class="h3 card-title mb-2">{{ $article->title }}</h1>
                        <p class="text-muted mb-1">
                            <strong>Produttore:</strong> {{ $article->author }}
                        </p>
                        <p class="text-muted mb-3">
                            <strong>Creato da:</strong> {{ $article->user?->name ?? 'Autore non disponibile' }}
                        </p>

                        <hr>

                        <h2 class="h6 text-uppercase text-muted mb-2">Descrizione tecnica</h2>
                        <div class="card-text flex-grow-1" style="white-space: pre-line;">
                            {{ $article->content }}
                        </div>

                        <hr>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2">
                            <small class="text-muted">
                                Pubblicato il {{ $article->created_at?->format('d/m/Y') }}
                            </small>

                            @auth
                                @if ($article->user_id == Auth::id())
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning btn-sm">
                                            Modifica
                                        </a>

                                        <form action="{{ route('articles.destroy', $article) }}" method="POST"
                                            onsubmit="return confirm('Vuoi davvero eliminare questo ricambio 3D?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Elimina
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>