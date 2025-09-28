@extends('layout')

@section('content')
    <h1 class="text-center mb-10">Üdv az oldalon {{ $user -> name }}!</h1>
    <div>Kifutók száma: {{ $enclosuresCount }}</div>
    <div>Állatok száma: {{ $animalsCount }}</div>
    <br><hr><br>
    <h2 class="text-3xl mb-5">Teendőid listája:</h2>
    @if (count($enclosures) == 0)
        <div class="bg-green-200 p-5 mb-5 border border-gray-300 rounded-lg">
            <div class="text-gray-500">Nincs további teendőd a mai napra!</div>
        </div>
    @else
        @foreach ($enclosures as $enclosure)
            <div class="bg-gray-200 p-5 mb-5 border-1 border-gray-300 rounded-lg">
                <div>Kifutó: <span class="text-2xl">{{Str::upper($enclosure -> name)}}</span></div>
                <div>Etetési idő: <span class="text-2xl">{{ substr($enclosure -> feeding_at, 0, 5)}}</span></div>
            </div>
        @endforeach
    @endif
@endsection
