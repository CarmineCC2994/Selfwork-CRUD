<x-layout :title="$user['name'] . ' ' . $user['surname'] . ' - 3D Spare Parts'">
    <header>
      <div class="container-fluid header">
        <div class="row h-100 justify-content-center align-items-center">
          <div class="col-md-6 col-12 text-center">
            <span class="badge bg-primary mb-2">Team 3D Spare Parts</span>
            <h3 class="text-white text-center text-color">{{ $user['name'] }} {{ $user['surname'] }}</h3>
            <h4 class="text-white text-center text-color mb-4">{{ $user['role'] }}</h4>
            <a href="{{ route('aboutUs') }}" class="btn btn-outline-dark btn-sm">
              &larr; Torna al team
            </a>
          </div>
        </div>
      </div>
    </header>
</x-layout>