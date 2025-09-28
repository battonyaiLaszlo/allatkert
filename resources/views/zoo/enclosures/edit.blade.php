@extends('layout')

@section('content')
<form action="{{ route('zoo.enclosures.updateEdited', ['id'=>$enclosure->id]) }}" method="post">
    @csrf
    @method('PATCH')
    <label for="">Név:</label><br>
    <input class="border-2 rounded-lg" type="text" name="name" id="name" value="{{ old('name', $enclosure->name) }}">
    @error('name')
        <span class="text-red-500 font-medium">{{ $message }}</span>
    @enderror
    <br>
    <label for="">Befogadó képesség:</label><br>
    <input class="border-2 rounded-lg" type="text" name="limit" id="limit" value="{{ old('limit', $enclosure->limit) }}">
    @error('limit')
        <span class="text-red-500 font-medium">{{ $message }}</span>
    @enderror
    <br>
    <label for="">Etetési idő:</label><br>
    <input class="border-2 rounded-lg" type="time" name="feeding_at" id="feeding_at" value="{{ old('feeding_at', $enclosure->feeding_at) }}">
    @error('feeding_at')
        <span class="text-red-500 font-medium">{{ $message }}</span>
    @enderror
    <br>
    <label for="">Dolgozók:</label><br>
    @php $selectedIds = old('user', $chosenIds ?? []) @endphp
    @foreach ($allUsers as $user)
        <input type="checkbox" value="{{$user -> id}}" name="user[]" id="{{ $user->id }}" {{ in_array($user->id, $selectedIds) ? 'checked' : ''}}/>
        <label for="{{$user->id}}">{{$user -> name}}</label><br>
    @endforeach
    <button type="submit" class="bg-blue-200 p-1 rounded-lg border-2 border-blue-500 mt-5">Mentés</button>
</form>
@endsection
