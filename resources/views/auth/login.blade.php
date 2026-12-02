<x-layout title="Accedi - 3D Spare Parts">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-5 bg-dark bg-opacity-75 p-4 rounded shadow text-white">
                <h2 class="text-center mb-4">Accedi</h2>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                        <label for="remember" class="form-check-label">Ricordami</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Accedi</button>
                </form>

                <p class="text-center mt-3 mb-0 small">
                    Non hai un account? <a href="{{ route('register') }}" class="text-info">Registrati</a>
                </p>
            </div>
        </div>
    </div>
</x-layout>