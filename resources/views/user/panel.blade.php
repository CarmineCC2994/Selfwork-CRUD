<x-layout>
    <x-slot name="title">Mio Profilo</x-slot>

    <div class="container my-5">
        <div class="row">
            <div class="col-12">
                <h1>Ciao, {{ $user->name }}!</h1>
                <p><strong>Email:</strong> {{ $user->email }}</p>
            </div>
        </div>
    </div>
</x-layout>