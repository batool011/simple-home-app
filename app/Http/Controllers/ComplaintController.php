<?php

namespace App\Http\Controllers;

use App\Contracts\ComplaintServiceInterface;
use App\Http\Requests\Complaint\UpdateComplaintStatusRequest;

class ComplaintController extends Controller
{
    public function __construct(private ComplaintServiceInterface $complaintService)
    {
    }

    public function index()
    {
        $complaints = $this->complaintService->all();

        return view('complaints.index', compact('complaints'));
    }

    public function updateStatus(UpdateComplaintStatusRequest $request, $id)
    {
        $validated = $request->validated();

        $complaint = $this->complaintService->find((int) $id);
        $this->complaintService->updateStatus($complaint, $validated['status']);

        return redirect('/complaints');
    }
}
