@extends('layout')

@section('content')
<form action="{{ route('zoo.enclosures.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <label for="name">Név:</label><br>
    <input class="border-2 rounded-lg" type="text" name="name" id="name" value="{{ old('name') }}">
    @error('name')
        <span class="text-red-500 font-medium">{{ $message }}</span>
    @enderror
    <br>
    <label for="size">Befogadó képesség:</label><br>
    <input class="border-2 rounded-lg" type="text" name="limit" id="limit" value="{{ old('limit') }}">
    @error('limit')
        <span class="text-red-500 font-medium">{{ $message }}</span>
    @enderror
    <br>
    <label for="type">Etetési idő:</label><br>
    <input class="border-2 rounded-lg mb-5" type="time" name="feeding_at" id="feeding_at" value="{{ old('feeding_at') }}">
    @error('feeding_at')
        <span class="text-red-500 font-medium">{{ $message }}</span>
    @enderror
    <br>
    <button type="submit" class="bg-blue-200 p-1 rounded-lg border-2 border-blue-500">Mentés</button>
</form>
@endsection
