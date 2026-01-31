<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Films;
use Illuminate\Http\Request;

class FilmsController extends Controller
{
    public function index(Request $request)
    {
        $query = Films::query();

        if ($request->has('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }
        if ($request->has('director')) {
            $query->where('director', 'like', '%' . $request->director . '%');
        }
        if ($request->has('release_date')) {
            $query->where('release_date', $request->release_date);
        }

        return response()->json($query->get());
    }

    public function show($id)
    {
        return response()->json(Films::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $film = Films::findOrFail($id);

        $film->update($request->only([
            'title',
            'episode_id',
            'director',
            'producer',
            'release_date'
        ]));

        return response()->json($film);
    }

    public function search(Request $request)
    {
        $q = $request->query('q');

        $query = \App\Models\Film::query();

        if ($q) {
            $query->where('title', 'like', "%$q%")
                ->orWhere('director', 'like', "%$q%")
                ->orWhere('producer', 'like', "%$q%");
        }

        return response()->json(['data' => $query->get()]);
    }


    public function destroy($id)
    {
        Films::findOrFail($id)->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}
