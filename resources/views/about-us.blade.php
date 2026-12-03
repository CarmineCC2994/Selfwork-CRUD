<x-layout title="Chi siamo - 3D Spare Parts">
    <header>
        <div class="container-fluid header">
            <div class="row h-100 justify-content-around align-items-center">
                <div class="col-12 col-md-6">
                    <h2 class="text-white text-color text-center">Chi siamo</h2>
                    <p class="text-white text-color">
                        Siamo un team di tecnici, maker e specialisti della stampa 3D. Il nostro store nasce con un obiettivo concreto: fornire ricambi affidabili, ugelli di precisione, hotend, estrusori e componenti meccanici testati sul campo per mantenere la tua stampante 3D sempre al massimo delle prestazioni. Che tu debba sostituire un componente usurato o fare un upgrade alla tua macchina, ti aiutiamo a trovare il pezzo giusto.
                    </p>
                </div>

                <div class="col-12 col-md-6 text-center">
                    <img src="{{ asset('storage/media/teamlabo.webp') }}" alt="Team 3D Spare Parts" class="img-fluid shadow rounded">
                </div>
            </div>
        </div>
    </header>

    <section>
        <div class="container userHeight">
            <div class="row h-100 justify-content-around align-items-center g-4">
                @foreach ($users as $user)
                    <div class="col-12 col-md-4 d-flex justify-content-center">
                        <div class="card" style="width: 18rem;">
                            <div class="card-body">
                                <h5 class="card-title">{{ $user['name'] }} {{ $user['surname'] }}</h5>
                                <h6 class="card-subtitle mb-2 text-body-secondary">{{ $user['role'] }}</h6>
                                <a href="{{ route('aboutUsDetail', ['name' => $user['name']]) }}" class="card-link">Leggi di più</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layout>