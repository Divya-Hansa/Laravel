<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicle::query();

        // Optional filters
        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        if ($request->has('model')) {
            $query->where('model', 'like', '%' . $request->model . '%');
        }
        if ($request->has('vehicle_class')) {
            $query->where('vehicle_class', 'like', '%' . $request->vehicle_class . '%');
        }

        return response()->json($query->get()); // return all data
    }

    public function show($id)
    {
        return response()->json(Vehicle::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::findOrFail($id);

        $vehicle->update($request->only([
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
            'vehicle_class'
        ]));

        return response()->json($vehicle);
    }

    public function search(Request $request)
    {
        $q = $request->query('q');

        $query = \App\Models\Vehicle::query();

        if ($q) {
            $query->where('name', 'like', "%$q%")
                ->orWhere('model', 'like', "%$q%")
                ->orWhere('manufacturer', 'like', "%$q%");
        }

        return response()->json(['data' => $query->get()]);
    }


    public function destroy($id)
    {
        Vehicle::findOrFail($id)->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}
