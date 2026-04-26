<?php

namespace App\Contracts;

use App\Models\Property;
use Illuminate\Database\Eloquent\Collection;

interface PropertyServiceInterface
{
    public function all(): Collection;

    public function find(int $id): Property;

    public function create(array $data): Property;

    public function update(Property $property, array $data): Property;

    public function delete(Property $property): void;
}
