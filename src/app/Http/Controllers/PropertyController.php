<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Http\Requests\StorePropertyRequest;
use Illuminate\Support\Facades\Auth;

class PropertyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create()
    {
        return view('properties.create');
    }

    public function index()
    {
        $properties = Property::latest()->paginate(10);
        return view('properties.index', compact('properties'));
    }

    public function store(StorePropertyRequest $request)
    {
        $property = Property::create([
            'user_id' => Auth::id(),
            ...$request->validated(),
        ]);

        return redirect()->back()->with('success', 'Property created');
    }

    public function update(StorePropertyRequest $request, Property $property)
    {
        $this->authorize('update', $property);

        $property->update($request->validated());

        return redirect()->back()->with('success', 'Property updated');
    }

    public function destroy(Property $property)
    {
        $this->authorize('delete', $property);

        $property->delete();

        return redirect()->back()->with('success', 'Property deleted');
    }
}
