<?php

namespace App\Http\Controllers;

use App\Contracts\PropertyServiceInterface;
use App\Http\Requests\Property\StorePropertyRequest;
use App\Http\Requests\Property\UpdatePropertyRequest;
class PropertyController extends Controller
{
    public function __construct(private PropertyServiceInterface $propertyService)
    {
    }

    public function index() {
        $properties = $this->propertyService->all();
        return view('properties.index', compact('properties'));
    }
    public function create() {
    return view('properties.create');
}

public function store(StorePropertyRequest $request) {
    $this->propertyService->create($request->validated());

    return redirect('/properties');
}
public function show($id) {
    $property = $this->propertyService->find((int) $id);
    return view('properties.show', compact('property'));
}

public function edit($id) {
    $property = $this->propertyService->find((int) $id);
    return view('properties.edit', compact('property'));
}

public function update(UpdatePropertyRequest $request, $id) {
    $property = $this->propertyService->find((int) $id);

    $this->propertyService->update($property, $request->validated());

    return redirect('/properties/' . $property->id);
}

public function destroy($id) {
    $property = $this->propertyService->find((int) $id);
    $this->propertyService->delete($property);

    return redirect('/properties');
}
}