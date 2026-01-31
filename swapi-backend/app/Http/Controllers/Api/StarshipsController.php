<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Starship;
use Illuminate\Http\Request;

class StarshipsController extends Controller
{
    public function index(Request $request)
    {
        $query = Starship::query();

        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        if ($request->has('model')) {
            $query->where('model', 'like', '%' . $request->model . '%');
        }
        if ($request->has('starship_class')) {
            $query->where('starship_class', 'like', '%' . $request->starship_class . '%');
        }

        return response()->json($query->get());
    }

    public function show($id)
    {
        return response()->json(Starship::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $starship = Starship::findOrFail($id);

        $starship->update($request->only([
            'name',
            'model',
            'manufacturer',
            'cost_in_credits',
            'length',
            'max_atmosphering_speed',
            'crew',
            'passengers',
            'cargo_capacity',
            'consumables',
            'hyperdrive_rating',
            'MGLT',
            'starship_class'
        ]));

        return response()->json($starship);
    }

    public function search(Request $request)
    {
        $q = $request->query('q');

        $query = \App\Models\Starship::query();

        if ($q) {
            $query->where('name', 'like', "%$q%")
                ->orWhere('model', 'like', "%$q%")
                ->orWhere('manufacturer', 'like', "%$q%");
        }

        return response()->json(['data' => $query->get()]);
    }


    public function destroy($id)
    {
        Starship::findOrFail($id)->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}
