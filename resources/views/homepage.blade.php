<x-layout title="3D Spare Parts">
    <header>
      <div class="container-fluid header">
        @if (session()->has('emailSent'))
          <div class="alert alert-success">
            {{ session('emailSent') }}
          </div>
        @endif
        @if (session()->has('emailError'))
          <div class="alert alert-danger">
            {{ session('emailError') }}
          </div>
        @endif
        @if (session()->has('message'))
          <div class="alert alert-success">
            {{ session('message') }}
          </div>
        @endif

        <div class="row h-100">
          <div class="col-12 d-flex justify-content-center align-items-center flex-column text-center">
            <h1 class="text-dark display-1 fw-bold text-color">3D Spare Parts</h1>
            <p class="lead mb-4">Pezzi di ricambio e componenti per stampanti 3D</p>
            <div class="d-flex gap-2">
              <a href="{{ route('articles.index') }}" class="btn btn-primary">Catalogo ricambi</a>
              <a href="{{ route('articles.create') }}" class="btn btn-outline-dark">Aggiungi ricambio</a>
            </div>
          </div>
        </div>
      </div>
    </header>
</x-layout>