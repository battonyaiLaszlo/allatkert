<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Enclosure;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class AnimalController extends Controller
{
    public function createAnimal() {
        if (!Auth::check() || !Auth::user() -> admin) return redirect('/login');
        $enclosures = \App\Models\Enclosure::all();
        return view('zoo.animals.create', ['enclosures' => $enclosures]);
    }

    public function storeNewAnimal() {
        if (!Auth::check() || !Auth::user() -> admin) return redirect('/login');

        $validated = request() -> validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'born_at' => 'required|date',
            'image_path' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'A név megadása kötelező.',
            'species.required' => 'A faj megadása kötelező.',
            'born_at.required' => 'A születési idő megadása kötelező.',

            'image_path.image' => 'Csak képfájlokat tölthet fel.',
            'image_path.mimes' => 'Csak JPEG, PNG, JPG és GIF fájlokat tölthet fel.',
            'image_path.max' => 'A fájl mérete nem haladhatja meg a 2 MB-ot.',
        ]);
        $validated['is_predator'] = request() -> has('is_predator');
        $validated['enclosure_id'] = request('enclosure_id');


        $enclosure = Enclosure::findOrFail(request('enclosure_id'));
        $animals = $enclosure -> animals;
        $predatorInEnclosure = false;
        $isNewAnimalPredator = request() -> has('is_predator');
        foreach($animals as $animal) {
            if ($animal -> is_predator) {
                $predatorInEnclosure = true;
                break;
            }
        }

        if (($predatorInEnclosure && !$isNewAnimalPredator) || (!$predatorInEnclosure && $isNewAnimalPredator && count($animals) > 0)) {
            return redirect()->back()->withErrors([
                'predator' => 'Sikertelen mentés! Nem lehet növényevő állat ragadozó állattal egy helyen.'
            ])->withInput();
        }

        if ($enclosure -> animals -> count() == $enclosure -> limit) {
            return redirect() -> back() -> withErrors([
                'predator' => "A kifutó már tele van."
            ]);
        }

        if (request() -> has('image_path')) {
            $filename = Str::uuid() . "." . request() -> file('image_path') -> extension();
            $validated['image_path'] = $filename;
            Storage::disk('public') -> put($filename, request() -> file('image_path') -> get());
        }

        Animal::create($validated);

        return redirect(route('zoo.enclosures')) -> with('success', 'Sikeres mentés!');
    }

    public function editAnimal($id) {
        if (!Auth::check() || !Auth::user() -> admin) return redirect('/login');

        return view('zoo.animals.edit', [
            'animal' => Animal::findOrFail($id),
            'enclosures' => Enclosure::all()
        ]);
    }

    public function storeEditedAnimal() {
        if (!Auth::check() || !Auth::user() -> admin) return redirect('/login');

        $enclosure = Enclosure::findOrFail(request('enclosure_id'));
        $animals = $enclosure -> animals;
        $predatorInEnclosure = false;
        $isNewAnimalPredator = request() -> has('is_predator');
        foreach($animals as $animal) {
            if ($animal -> is_predator) {
                $predatorInEnclosure = true;
                break;
            }
        }

        if (($predatorInEnclosure && !$isNewAnimalPredator && count($animals) > 1) || (!$predatorInEnclosure && $isNewAnimalPredator && count($animals) > 1)) {
            return redirect()->back()->withErrors([
                'predator' => 'Sikertelen mentés! Nem lehet növényevő állat ragadozó állattal egy helyen.'
            ])->withInput();
        }

        $animal = Animal::findOrFail(request('id'));

        if ($enclosure -> animals -> count() == $enclosure -> limit && $animal -> enclosure_id != $enclosure -> id) {
            return redirect() -> back() -> withErrors([
                'predator' => "A kifutó már tele van."
            ]);
        }

        $validated = request() -> validate([
            'name' => 'required|string|max:255',
            'species' => 'required|string|max:255',
            'born_at' => 'required|date',
            'image_path' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'A név megadása kötelező.',
            'species.required' => 'A faj megadása kötelező.',
            'born_at.required' => 'A születési idő megadása kötelező.',

            'image_path.image' => 'Csak képfájlokat tölthet fel.',
            'image_path.mimes' => 'Csak JPEG, PNG, JPG és GIF fájlokat tölthet fel.',
            'image_path.max' => 'A fájl mérete nem haladhatja meg a 2 MB-ot.',
        ]);
        $validated['is_predator'] = request() -> has('is_predator');
        $validated['enclosure_id'] = request('enclosure_id');

        if (request() -> has('image_path')) {
            $filename = Str::uuid() . "." . request() -> file('image_path') -> extension();
            $validated['image_path'] = $filename;
            Storage::disk('public') -> put($filename, request() -> file('image_path') -> get());

            if ($animal -> image_path) {
                Storage::disk('public') -> delete($animal -> image_path);
            }
        }
        $animal -> update($validated);
        return redirect('enclosures/' . $animal->enclosure_id) -> with('success', 'Sikeres mentés!');
    }

    public function deleteAnimal($id) {
        if (!Auth::check() || !Auth::user() -> admin) return redirect('/login');

        $animal = Animal::findOrFail($id);
        $enclosure_id = $animal -> enclosure_id;

        $animal -> enclosure_id = null;
        $animal -> deleted_at = now();
        $animal -> save();

        return redirect('enclosures/' . $enclosure_id) -> with('success', 'Sikeres archiválás!');
    }

    public function listArchivedAnimals() {
        if (!Auth::check() || !Auth::user() -> admin) return redirect('/login');

        $animals = Animal::onlyTrashed()->orderBy('deleted_at', 'desc')->get();

        return view('zoo.animals.archive', ['animals' => $animals, 'enclosures' => Enclosure::all()]);
    }

    public function restoreAnimal($id) {
        if (!Auth::check() || !Auth::user() -> admin) return redirect('/login');

        $animal = Animal::withTrashed()->findOrFail($id);
        $enclosure = Enclosure::findOrFail(request('enclosure_id'));
        $enclosureAnimals = $enclosure -> animals() -> get();

        $predatorInEnclosure = false;
        $isNewAnimalPredator = $animal -> is_predator == 1;
        foreach($enclosureAnimals as $otherAnimal) {
            if ($otherAnimal -> is_predator) {
                $predatorInEnclosure = true;
                break;
            }
        }

        if (($predatorInEnclosure && !$isNewAnimalPredator) || (!$predatorInEnclosure && $isNewAnimalPredator && count($enclosureAnimals) > 0)) {
            return redirect()->back()->withErrors([
                'predator' => 'Sikertelen visszaállítás! Nem lehet növényevő állat ragadozó állattal egy helyen.'
            ])->withInput();
        }

        if ($enclosure -> animals -> count() == $enclosure -> limit) {
            return redirect() -> back() -> withErrors([
                'predator' => "A kifutó már tele van."
            ]);
        }

        $animal->deleted_at = null;
        $animal->enclosure_id = request('enclosure_id');
        $animal->save();

        return redirect() -> back() -> with(['success'=>'Sikeres visszaállítás!']);
    }
}
