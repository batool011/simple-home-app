<?php

namespace App\Http\Controllers\Api;

use App\Contracts\ComplaintServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\Complaint\StoreComplaintRequest;

class ComplaintController extends Controller
{   
    public function __construct(private ComplaintServiceInterface $complaintService)
    {
    }

    public function index()
    {
        return response()->json($this->complaintService->all());
    }

    public function store(StoreComplaintRequest $request)
    {
        $validated = $request->validated();

        $complaint = $this->complaintService->create([
            'title' => $validated['title'],
            'message' => $validated['message'],
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Complaint created successfully',
            'data' => $complaint
        ],200);
    }

}