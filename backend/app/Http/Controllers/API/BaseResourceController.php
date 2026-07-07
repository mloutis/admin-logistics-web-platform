<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

abstract class BaseResourceController extends Controller
{
    protected string $modelClass;

    public function index()
    {
        return response()->json(($this->modelClass)::all());
    }

    public function store(Request $request)
    {
        $record = ($this->modelClass)::create($request->all());
        return response()->json($record, 201);
    }

    public function show(string $id)
    {
        return response()->json(($this->modelClass)::findOrFail($id));
    }

    public function update(Request $request, string $id)
    {
        $record = ($this->modelClass)::findOrFail($id);
        $record->update($request->all());
        return response()->json($record);
    }

    public function destroy(string $id)
    {
        $record = ($this->modelClass)::findOrFail($id);
        $record->delete();
        return response()->json(null, 204);
    }
}
