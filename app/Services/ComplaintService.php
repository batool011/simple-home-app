<?php

namespace App\Services;

use App\Contracts\ComplaintServiceInterface;
use App\Models\Complaint;
use Illuminate\Database\Eloquent\Collection;

class ComplaintService implements ComplaintServiceInterface
{
    public function all(): Collection
    {
        return Complaint::latest()->get();
    }

    public function find(int $id): Complaint
    {
        return Complaint::findOrFail($id);
    }

    public function create(array $data): Complaint
    {
        $complaint = new Complaint();
        $complaint->title = $data['title'];
        $complaint->message = $data['message'];
        $complaint->status = $data['status'];
        $complaint->save();

        return $complaint;
    }

    public function updateStatus(Complaint $complaint, string $status): Complaint
    {
        $complaint->update([
            'status' => $status,
        ]);

        return $complaint;
    }
}
