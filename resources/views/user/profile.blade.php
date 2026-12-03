<x-layout>

<div class="container-fluid mangas">
    <div class="row">
        <h2 class="text-dark text-color text-center">Profilo di {{ Auth::user()->name }}</h2>

        @forelse (Auth::user()->articles as $article)
            <div class="col-12 col-md-4 mb-3">
                <x-card :article="$article" />
            </div>
        @empty
            <div class="col-12 text-center">
                <h3 class="text-dark text-color text-center">Non hai ancora pubblicato nessun ricambio 3D</h3>
                <a href="{{ route('articles.create') }}" class="btn btn-outline-warning mt-2">Pubblica il tuo primo ricambio</a>
            </div>
        @endforelse
    </div>
</div>

</x-layout>