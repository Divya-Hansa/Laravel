<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Planet;
use Illuminate\Http\Request;

class PlanetsController extends Controller
{
    public function index(Request $request)
    {
        $query = Planet::query();

        // Optional filters
        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        return response()->json($query->get()); // return all, no pagination for now
    }

    public function show($id)
    {
        return response()->json(Planet::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $planet = Planet::findOrFail($id);

        $planet->update($request->only([
            'name',
            'climate',
            'terrain',
            'population'
        ]));

        return response()->json($planet);
    }
    
    public function search(Request $request)
    {
        $q = $request->query('q');

        $query = \App\Models\Planet::query();

        if ($q) {
            $query->where('name', 'like', "%$q%")
                ->orWhere('climate', 'like', "%$q%")
                ->orWhere('terrain', 'like', "%$q%");
        }

        return response()->json(['data' => $query->get()]);
    }


    public function destroy($id)
    {
        Planet::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}
