<?php

namespace App\Http\Controllers;

use App\Models\Enclosure;
use App\Models\Animal;
use App\Models\EnclosureUser;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ZooController extends Controller
{

    public function index() {
        if (!Auth::check()) return redirect('/login');

        $enclosures = User::findOrFail(Auth::user() -> id) -> enclosures() -> where('feeding_at', '>', now() -> addHour(2) -> format('H:i:s'));

        return view('zoo.index', [
            "enclosuresCount" => Enclosure::count(),
            "animalsCount" => Animal::whereNull('deleted_at') -> count(),
            "user" => Auth::user(),
            "enclosures" => $enclosures->orderBy('feeding_at') -> get(),
            "now" => now() -> addHour(2),
            "emptyList" => [] // üres teendő lista szimulálásához
        ]);
    }

    public function listEnclosures() {
        if (!Auth::check()) return redirect('/login');

        $admin = Auth::user() -> admin;

        if ($admin) {
            $enclosures = Enclosure::withCount('animals')
                ->orderBy('name')
                ->paginate(5);
        } else {
            $enclosures = User::find(Auth::user() -> id)
                ->enclosures()
                ->withCount('animals')
                ->orderBy('name')
                ->paginate(5);
        }

        return view('zoo.enclosures', [
            "enclosures" => $enclosures,
        ]);
    }

    public function createNewEnclosure() {
        if (!Auth::check() || !Auth::user() -> admin) return redirect('/login');
        return view('zoo.enclosures.create', []);
    }

    public function storeNewEnclosure() {
        if (!Auth::check() || !Auth::user() -> admin) return redirect('/login');

        $validated = request() -> validate([
            'name' => 'required|string|max:255',
            'limit' => 'required|integer|min:1|max:100',
            'feeding_at' => 'required|date_format:H:i',
        ],[
            'name.required' => 'A név megadása kötelező!',
            'name.string' => 'A névnek szövegnek kell lennie!',
            'name.max' => 'A név maximum 255 karakter lehet!',

            'limit.required' => 'A méret megadása kötelező!',
            'limit.integer' => 'A méretnek egész számnak kell lennie!',
            'limit.min' => 'A méret minimum 1 lehet!',
            'limit.max' => 'A méret maximum 100 lehet!',

            'feeding_at.required' => 'Az etetés időpontjának megadása kötelező!',
            'feeding_at.date_format' => 'Az etetés időpontját HH:MM formátumban kell megadni!',
        ]);

        Enclosure::create($validated);
        return redirect() -> route('zoo.enclosures', []) -> with('success', 'Sikeres mentés!');
    }

    public function editEnclosure($id) {
        if (!Auth::check() || !Auth::user() -> admin) return redirect('/login');

        $enclosure = Enclosure::findOrFail($id);
        $allUsers = User::all();
        $chosenIds = $enclosure -> users -> pluck('id') -> toArray();
        return view('zoo.enclosures.edit', [
            "enclosure" => $enclosure,
            "allUsers" => $allUsers,
            "chosenIds" => $chosenIds,
        ]);
    }

    public function storeEditedEnclosure() {
        if (!Auth::check() || !Auth::user() -> admin) return redirect('/login');

        $validated = request() -> validate([
            'name' => 'required|string|max:255',
            'limit' => 'required|integer|min:1|max:100',
            'feeding_at' => 'required|date_format:H:i:s',
        ],[
            'name.required' => 'A név megadása kötelező!',
            'name.string' => 'A névnek szövegnek kell lennie!',
            'name.max' => 'A név maximum 255 karakter lehet!',

            'limit.required' => 'A méret megadása kötelező!',
            'limit.integer' => 'A méretnek egész számnak kell lennie!',
            'limit.min' => 'A méret minimum 1 lehet!',
            'limit.max' => 'A méret maximum 100 lehet!',

            'feeding_at.required' => 'Az etetés időpontjának megadása kötelező!',
            'feeding_at.date_format' => 'Az etetés időpontját HH:MM formátumban kell megadni!',
        ]);

        $enclosure = Enclosure::findOrFail(request('id'));
        $enclosure -> update($validated);

        $ids = request("user", []);

        EnclosureUser::where('enclosure_id', request('id')) -> delete();
        foreach ($ids as $id) {
            EnclosureUser::create([
                "user_id" => $id,
                "enclosure_id" => request('id')
            ]);
        }

        return redirect() -> route('zoo.enclosures', []) -> with('success', 'Sikeres mentés!');
    }

    public function showEnclosure($id) {
        if (!Auth::check()) return redirect('/login');

        $usersIds = Enclosure::findOrFail($id) -> users() -> pluck('users.id') -> toArray();
        if (!in_array(Auth::user() -> id, $usersIds) && !Auth::user() -> admin) {
            return redirect() -> route('zoo.enclosures', []) -> with('error', 'Nincs jogosultságod a kifutó megtekintéséhez!');
        }

        $animals = Enclosure::findOrFail($id) -> animals() -> orderBy('species') -> orderBy('born_at') -> get();
        $isPredatorIn = false;
        foreach($animals as $animal) {
            if ($animal -> is_predator) {
                $isPredatorIn = true;
                break;
            }
        }

        return view('zoo.enclosures.show', [
            "enclosure" => Enclosure::findOrFail($id),
            "animals" => $animals,
            "isPredatorIn" => $isPredatorIn
        ]);
    }


    public function deleteEnclosure($id) {
        if (!Auth::check() || !Auth::user() -> admin) return redirect('/login');

        $enclosure = Enclosure::findOrFail($id);
        $animals = $enclosure -> animals;

        if ($animals -> count() > 0) {
            return redirect() -> route('zoo.enclosures', []) -> with('error', 'Törlés sikertelen! A kifutó nem üres!');
        }

        $enclosure -> delete();
        return redirect() -> route('zoo.enclosures', []) -> with('success', 'Sikeres törlés!');
    }
}
