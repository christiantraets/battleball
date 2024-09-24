@extends('layout.app')

@section('title', 'Habbo\'s server time')

@section('content')
    <div class="row pt-3">
        <div class="col-md-12">
            <div class="card yellow">
                <div class="card-body">
                    <h3 class="card-title">Habbo servertime</h3>
                    <p>The Servertime (UTC) is:</p>
                    <p id="convertedDate" class="lead fw-bold"></p>
                    <p>Your local time is:</p>
                    <p id="owntimezone" class="lead fw-bold"></p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // De API URL waar de timestamp wordt opgehaald
        const apiUrl = 'https://origins.habbo.com/api/public/info/time'; // Vervang dit met de werkelijke API-url

        // Functie om de timestamp te converteren en weer te geven
        async function fetchAndDisplayTimestamp() {
            try {
                // Haal de timestamp op via een API-aanroep
                const response = await fetch(apiUrl);
                const data = await response.json();
                const epochTimestamp = data.time; // Zorg dat de response de juiste timestamp bevat

                // Initieer servertijd en lokale tijd
                let serverDate = new Date(epochTimestamp);
                let localDate = new Date(epochTimestamp); // Voor lokale tijd

                // Functie voor uniforme datumopmaak (dd-mm-yyyy hh:mm:ss)
                function formatDateUTC(d) {
                    const day = String(d.getUTCDate()).padStart(2, '0');
                    const month = String(d.getUTCMonth() + 1).padStart(2, '0'); // Maand is 0-gebaseerd
                    const year = d.getUTCFullYear();
                    const hours = String(d.getUTCHours()).padStart(2, '0');
                    const minutes = String(d.getUTCMinutes()).padStart(2, '0');
                    const seconds = String(d.getUTCSeconds()).padStart(2, '0');
                    return `${day}-${month}-${year} ${hours}:${minutes}:${seconds}`;
                }

                function formatDateLocal(d) {
                    const day = String(d.getDate()).padStart(2, '0');
                    const month = String(d.getMonth() + 1).padStart(2, '0'); // Maand is 0-gebaseerd
                    const year = d.getFullYear();
                    const hours = String(d.getHours()).padStart(2, '0');
                    const minutes = String(d.getMinutes()).padStart(2, '0');
                    const seconds = String(d.getSeconds()).padStart(2, '0');
                    return `${day}-${month}-${year} ${hours}:${minutes}:${seconds}`;
                }

                // Functie om de tijd elke seconde te updaten
                function updateTimes() {
                    // Voeg 1 seconde toe aan beide datums
                    serverDate.setSeconds(serverDate.getSeconds() + 1);
                    localDate.setSeconds(localDate.getSeconds() + 1);

                    // Update de UI
                    document.getElementById('convertedDate').textContent = formatDateUTC(serverDate);
                    document.getElementById('owntimezone').textContent = formatDateLocal(localDate);
                }

                // Eerste keer tonen van de tijden
                updateTimes();

                // Elke seconde de tijd updaten
                setInterval(updateTimes, 9000);

            } catch (error) {
                console.error('Error fetching timestamp:', error);
            }
        }

        // Roep de functie aan bij het laden van de pagina
        fetchAndDisplayTimestamp();
    </script>
@endpush
