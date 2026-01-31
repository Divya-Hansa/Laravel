<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Species;
use Illuminate\Http\Request;

class SpeciesController extends Controller
{
    public function index(Request $request)
    {
        $query = Species::query();

        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        if ($request->has('classification')) {
            $query->where('classification', 'like', '%' . $request->classification . '%');
        }
        if ($request->has('language')) {
            $query->where('language', 'like', '%' . $request->language . '%');
        }

        return response()->json($query->get());
    }

    public function show($id)
    {
        return response()->json(Species::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $species = Species::findOrFail($id);

        $species->update($request->only([
            'name',
            'classification',
            'designation',
            'average_height',
            'skin_colors',
            'hair_colors',
            'eye_colors',
            'average_lifespan',
            'language'
        ]));

        return response()->json($species);
    }

    public function search(Request $request)
    {
        $q = $request->query('q');

        $query = \App\Models\Species::query();

        if ($q) {
            $query->where('name', 'like', "%$q%")
                ->orWhere('classification', 'like', "%$q%")
                ->orWhere('language', 'like', "%$q%");
        }

        return response()->json(['data' => $query->get()]);
    }


    public function destroy($id)
    {
        Species::findOrFail($id)->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}
