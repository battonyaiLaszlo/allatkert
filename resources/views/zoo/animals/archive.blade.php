@extends('layout')

@section('content')
    @if (session('success'))
        <div class="bg-green-200 p-3 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->has('predator'))
        <div class="bg-red-200 p-3 rounded-lg mb-5">
            {{ $errors->first('predator') }}
        </div>
    @endif
    @if (count($animals) == 0)
    <div class="bg-green-200 p-5 mb-5 border-1 border-gray-300 rounded-lg">
        <div class="text-gray-500">Jelenleg nincs archivált állat.</div>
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
                        <div>Archiválva: <span class="text-2xl">{{ \Carbon\Carbon::parse($animal -> deleted_at) -> format('Y.m.d')}}</span></div>
                    </div>
                </div>
                <div class="flex mt-auto">
                    @if (Auth::user() -> admin)
                        <form action="{{route('zoo.animals.restore', ['id'=>$animal->id])}}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="hover:text-green-500 hover:border-green-500 ml-3 border border-black p-1 rounded-lg">visszaállítás</button>
                            <select name="enclosure_id" id="" class="border-1 rounded-lg  ml-2 mr-2">
                                @foreach ($enclosures as $enclosure)
                                    <option value="{{$enclosure->id}}">{{$enclosure->name}}</option>
                                @endforeach
                            </select>
                        </form>
                        <div class="mt-auto mb-auto">kifutóba</div>
                    @endif
                </div>
            </div>
        @endforeach
    @endif
@endsection
