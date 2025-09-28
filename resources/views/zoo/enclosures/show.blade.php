@extends('layout')

@section('content')
    @if (session('success'))
    <div class="bg-green-200 p-3 rounded-lg mb-5">
        {{ session('success') }}
    </div>
    @endif
    <div class="flex justify-between">
        <div>
            <div>Kifutó neve: {{ $enclosure -> name }}</div>
            <div>Befogadó képesség: {{ $enclosure -> limit }}</div>
            <div>Állatok száma: {{ count($animals) }}</div>
        </div>
        <div>
            @if ($isPredatorIn)
                <div class="text-red-500">Figyelem! Ragadozó állat van a kifutóban!</div>
            @endif
        </div>
    </div>
    <br><hr><br>
    <h2 class="text-3xl mb-5">Állatok listája:</h2>
    @if (count($animals) == 0)
        <div class="bg-green-200 p-5 mb-5 border-1 border-gray-300 rounded-lg">
            <div class="text-gray-500">Jelenleg nincs állat a kifutóban.</div>
        </div>
    @else
        @foreach ($animals as $animal)
            <div class="flex justify-between bg-gray-200 p-5 mb-5 border-1 border-gray-300 rounded-lg">
                <div class="flex">
                    <div>
                        @if ($animal -> image_path != null)
                            <img class="rounded-lg mr-5 max-w-[100px] max-h-[100px]" src="{{ asset('storage/' . $animal -> image_path) }}" alt="">
                        @else
                            <img class="rounded-lg mr-5" src="https://placehold.co/100x100?text=Animal" alt="">
                        @endif
                    </div>
                    <div>
                        <div>Neve: <span class="text-2xl">{{Str::upper($animal -> name)}}</span></div>
                        <div>Fajtája: <span class="text-2xl">{{$animal -> species}}</span></div>
                        <div>Született: <span class="text-2xl">{{ \Carbon\Carbon::parse($animal -> born_at) -> format('Y.m.d')}}</span></div>
                    </div>
                </div>
                <div class="flex mt-auto">
                    @if (Auth::user() -> admin)
                        <form action="{{route('zoo.animals.edit', ['id'=>$animal->id])}}" method="GET">
                            @csrf
                            <button type="submit" class="hover:text-yellow-500 hover:border-yellow-500 ml-3 border border-black p-1 rounded-lg">szerkesztés</button>
                        </form>
                        <form action="{{route('zoo.animals.delete', ['id'=>$animal->id])}}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="hover:text-red-500 hover:border-red-500 ml-3 border border-black p-1 rounded-lg">archiválás</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    @endif
@endsection
