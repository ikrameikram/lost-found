<?php

namespace App\Http\Controllers;

use App\Models\Obj;
use Illuminate\Http\Request;
use App\Http\Requests\StoreObjRequest;
use App\Http\Requests\UpdateObjRequest;
use App\Http\Requests\FilterObjRequest; 

class ObjController extends Controller
{
    public function index(FilterObjRequest $request) {
        $filters = $request->validated();
        $query = Obj::with('user');

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (isset($filters['location'])) {
            $query->where('location', 'like', '%' . $filters['location'] . '%');
        }

        return $query->where('status', 'actif')->latest()->get();
    }

    public function indexAdmin() {
        return Obj::with('user')->latest()->get();
    }

    public function store(StoreObjRequest $request) {
        $obj = $request->user()->objects()->create($request->validated());
        return response()->json($obj, 201);
    }

    public function userObjects(Request $request) {
        return $request->user()->objects()->latest()->get();
    }

    public function update(UpdateObjRequest $request, $id) {
        $obj = Obj::findOrFail($id);

        if ($request->user()->role !== 'admin' && $request->user()->id !== $obj->user_id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $obj->update($request->validated());
        return response()->json($obj);
    }

    public function destroy(Request $request, $id) {
        $obj = Obj::findOrFail($id);
        
        if ($request->user()->role !== 'admin' && $request->user()->id !== $obj->user_id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }
        $obj->delete();
        return response()->json(['message' => 'Supprimé']);
    }
}