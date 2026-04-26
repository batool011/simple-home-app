<?php

namespace App\Services;

use App\Contracts\PropertyServiceInterface;
use App\Models\Property;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;

class PropertyService implements PropertyServiceInterface
{
    public function all(): Collection
    {
        return Property::latest()->get();
    }

    public function find(int $id): Property
    {
        return Property::findOrFail($id);
    }

    public function create(array $data): Property
    {
        $property = new Property();
        $property->title = $data['title'];
        $property->description = $data['description'];
        $property->price = $data['price'];
        $property->location = $data['location'];
        $property->bedrooms = $data['bedrooms'];
        $property->bathrooms = $data['bathrooms'];
        $property->area = $data['area'];
        $property->status = $data['status'];
        $property->save();

        return $property;
    }

    public function update(Property $property, array $data): Property
    {
        $property->update(Arr::only($data, [
            'title',
            'description',
            'price',
            'location',
            'bedrooms',
            'bathrooms',
            'area',
            'status',
        ]));

        return $property;
    }

    public function delete(Property $property): void
    {
        $property->delete();
    }
}
