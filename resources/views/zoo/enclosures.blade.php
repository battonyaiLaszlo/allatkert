@extends('layout')

@section('content')
    @if (session('success'))
        <div class="bg-green-200 p-3 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-200 p-3 rounded-lg mb-5">
            {{ session('error') }}
        </div>
    @endif
    @if (Auth::user() -> admin)
        <a href="{{ route('zoo.enclosures.create')}}" class="text-blue-500 hover:text-blue-800 hover:border-blue-800 ml-3 border border-blue-500 p-1 rounded-lg">Új kifutó</a>
    @endif
    <br><br>
    @foreach ($enclosures as $enclosure)
        <div class="flex justify-between bg-gray-200 p-5 mb-5 border-1 border-gray-300 rounded-lg">
            <div>
                <div>Kifutó: <span class="text-2xl">{{Str::upper($enclosure -> name)}}</span></div>
                <div>Állatok száma: <span class="text-2xl">{{ $enclosure -> animals_count }}</span>/{{$enclosure -> limit}}</div>
            </div>

                <div class="flex h-full items-center mt-auto">
                    <a href="{{ route('zoo.enclosures.show', ['id'=>$enclosure->id]) }}" class="hover:text-green-500 hover:border-green-500 ml-3 border border-black p-1 rounded-lg">megtekintés</a>
                    @if (Auth::user() -> admin)
                        <a href="{{ route('zoo.enclosures.edit', ['id'=>$enclosure->id]) }}" class="hover:text-yellow-500 hover:border-yellow-500 ml-3 border border-black p-1 rounded-lg">szerkesztés</a>
                        <form action="{{ route('zoo.enclosures.delete', ['id'=>$enclosure->id]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="hover:text-red-500 hover:border-red-500 ml-3 border border-black p-1 rounded-lg">törlés</button>
                        </form>
                    @endif
                </div>
        </div>
    @endforeach

    <!-- Paginációs linkek -->
    <br>
    <div class="flex justify-center">
        {{ $enclosures->links() }}
    </div>
@endsection
