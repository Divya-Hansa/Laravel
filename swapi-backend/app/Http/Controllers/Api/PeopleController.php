<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\People;
use Illuminate\Http\Request;

class PeopleController extends Controller
{
    public function index(Request $request)
    {
        $query = People::query();

        // optional filters
        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->has('gender')) {
            $query->where('gender', $request->gender);
        }

        $people = $query->get();
        return response()->json(
            $people
        );
    }

    public function show($id)
    {
        return response()->json(
            People::findOrFail($id)
        );
    }

    public function update(Request $request, $id)
    {
        $person = People::findOrFail($id);

        $person->update($request->only([
            'name',
            'height',
            'mass',
            'gender'
        ]));

        return response()->json($person);
    }

    public function search(Request $request)
{
    $q = $request->query('q');

    $query = \App\Models\People::query();

    if ($q) {
        $q = strtolower($q);
        $query->whereRaw('LOWER(name) LIKE ?', ["%$q%"])
              ->orWhereRaw('LOWER(gender) LIKE ?', ["%$q%"])
              ->orWhereRaw('LOWER(birth_year) LIKE ?', ["%$q%"]);
    }

    $results = $query->get();

    return response()->json(['data' => $results]);
}



    public function destroy($id)
    {
        People::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}
