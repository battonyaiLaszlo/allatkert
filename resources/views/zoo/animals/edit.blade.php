@extends('layout')

@section('content')
    @if ($errors->has('predator'))
        <div class="bg-red-200 p-3 rounded-lg mb-5">
            {{ $errors->first('predator') }}
        </div>
    @endif
    <form action="{{ route('zoo.animals.updateEdited', ['id'=>$animal->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <label for="name">Név:</label><br>
        <input class="border-2 rounded-lg" type="text" name="name" id="name" value="{{ old('name', $animal->name) }}">
        @error('name')
            <span class="text-red-500 font-medium">{{ $message }}</span>
        @enderror
        <br><br>
        <label for="species">Faj:</label><br>
        <input class="border-2 rounded-lg" type="text" name="species" id="species" value="{{ old('species', $animal->species) }}">
        @error('species')
            <span class="text-red-500 font-medium">{{ $message }}</span>
        @enderror
        <br><br>
        <label for="is_predator">Ragadozó </label>
        @php $checked = old('is_predator', $animal->is_predator == 1 ) @endphp
        <input class="border-2 rounded-lg" type="checkbox" name="is_predator" id="is_predator" value="{{true}}" {{ $checked ? 'checked' : '' }}>
        @error('is_predator')
            <span class="text-red-500 font-medium">{{ $message }}</span>
        @enderror
        <br><br>
        <label for="type">Születési idő:</label><br>
        <input class="border-2 rounded-lg mb-5" type="datetime-local" name="born_at" value="{{ old('born_at', \Carbon\Carbon::parse($animal->born_at)->format('Y-m-d\TH:i')) }}">
        @error('born_at')
            <span class="text-red-500 font-medium">{{ $message }}</span>
        @enderror
        <br>
        <label for="image_path">Állat képe: (új kép feltöltése nélkül az eddigi marad)</label><br>
        <input type="file" name="image_path" id="image_path" class="border-2 rounded-lg mb-5"><br>
        @error('image_path')
            <span class="text-red-500 font-medium">{{ $message }}</span>
        @enderror
        <label for="enclosure_id">Kifutó:</label><br>
        <select name="enclosure_id" id="enclosure_id" class="border-2 rounded-lg mb-5">
            @foreach ($enclosures as $enclosure)
                <option value="{{ $enclosure->id }}" {{ old('enclosure_id', $animal->enclosure_id) == $enclosure->id ? 'selected' : '' }}>
                    {{ $enclosure->name }}
                </option>
            @endforeach
        </select>
        @error('enclosure_id')
            <span class="text-red-500 font-medium">{{ $message }}</span>
        @enderror
        <br>
        <button type="submit" class="bg-blue-200 p-1 rounded-lg border-2 border-blue-500">Mentés</button>
    </form>
@endsection
