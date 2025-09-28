<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Zoo</title>
        @vite(["resources\css\app.css", "resources\js\app.js"])
    </head>
    <body>

        <header class="bg-gray-500 text-white p-5 ">
            <h1 class="size-full text-center mt-5 mb-10 text-2xl">Zoo Webalkalmazás</h1>
            <div class="flex justify-between mt-5">
                <div class="flex">
                    <a href="{{ route('zoo.index') }}" class="text-white hover:text-blue-100 px-2 py-1">Főoldal</a>
                    <a href="{{ route('zoo.enclosures') }}" class="text-white hover:text-blue-100 px-2 py-1 ml-2">Kifutók</a>
                    @if (Auth::user() -> admin)
                        <a href="{{ route('zoo.animals.create') }}" class="text-white hover:text-blue-100 px-2 py-1 ml-2">Új állat</a>
                        <a href="{{ route('zoo.animals.archives') }}" class="text-white hover:text-blue-100 px-2 py-1 ml-2">Archivált állatok</a>
                    @endif
                    <!--<a href="" class="text-white hover:text-blue-100 px-2 py-1 ml-2">Állatok</a>-->
                </div>
                <div class="flex">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-white hover:text-blue-100 px-2 py-1 ml-2">Kijelentkezés</button>
                    </form>
                </div>
            </div>
        </header>
        <div class="p-5">@yield('content')</div>
    </body>
</html>
