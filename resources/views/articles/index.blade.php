<x-layout title="Tutti i ricambi 3D">
    <div class="container py-5 carinello">
        <div class="text-center mb-4">
            <h1 class="display-5 fw-bold text-white">Tutti i ricambi 3D:</h1>
            @auth
                <a href="{{ route('articles.create') }}" class="btn btn-primary btn-sm mt-2">
                    + Aggiungi ricambio
                </a>
            @endauth
        </div>

        @if (session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @endif

        <div class="row justify-content-center g-4">
            @forelse ($articles as $article)
                <div class="col-auto">
                    <x-card :article="$article" />
                </div>
            @empty
                <div class="col-12 text-center">
                    <div class="alert alert-light d-inline-block">
                        Nessun ricambio presente al momento.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</x-layout>