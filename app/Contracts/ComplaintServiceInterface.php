<?php

namespace App\Contracts;

use App\Models\Complaint;
use Illuminate\Database\Eloquent\Collection;

interface ComplaintServiceInterface
{
    public function all(): Collection;

    public function find(int $id): Complaint;

    public function create(array $data): Complaint;

    public function updateStatus(Complaint $complaint, string $status): Complaint;
}
