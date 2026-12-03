@props(['article'])

<div class="card shadow border-0 h-100" style="width: 18rem;">
    <img
        src="{{ $article->img ? asset('storage/' . $article->img) : 'https://placehold.co/400x500?text=3D+Spare+Part' }}"
        class="card-img-top"
        alt="Immagine di {{ $article->title }}"
        style="height: 260px; object-fit: cover;"
    >

    <div class="card-body d-flex flex-column">
        <h5 class="card-title text-truncate" title="{{ $article->title }}">
            Ricambio: {{ $article->title }}
        </h5>
        <h6 class="card-subtitle mb-2 text-muted text-truncate" title="{{ $article->author }}">
            Autore: {{ $article->author }}
        </h6>
        <p class="card-text small text-secondary mb-3">
            {{ \Illuminate\Support\Str::limit($article->content, 38) }}
        </p>
        <p>Creato da: {{ $article->user?->name ?? 'Autore non disponibile' }}</p>

        <div class="mt-auto d-flex gap-2">
            <a href="{{ route('articles.show', $article) }}" class="btn btn-primary btn-sm">
                Leggi di più
            </a>

            @auth
                @if ($article->user_id == Auth::id())
                    <a href="{{ route('articles.edit', $article) }}" class="btn btn-primary btn-sm">
                        Modifica ricambio
                    </a>
                @endif
            @endauth
        </div>
    </div>
</div>