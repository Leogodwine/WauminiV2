<?php
// File: app/Http/Controllers/MemberController.php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class MemberController extends Controller
{
    public function store(Request $request)
    {
        // Debug: Log received data
        \Log::info('Received member data:', $request->all());
        
        // Validation rules
        $rules = [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone_number' => 'required|string|max:20',
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:male,female',
            'nida_number' => 'nullable|string|max:20',
            'tribe' => 'required|string|max:100',
            'other_tribe' => 'nullable|required_if:tribe,Other|string|max:100',
            'region' => 'required|string|max:100',
            'district' => 'required|string|max:100',
            'ward' => 'required|string|max:100',
            'street' => 'required|string|max:255',
            'address' => 'required|string',
            'living_with_family' => 'required|in:yes,no',
            'family_relationship' => 'nullable|required_if:living_with_family,yes|string|max:100',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        // Custom validation messages
        $messages = [
            'full_name.required' => 'Full name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'phone_number.required' => 'Phone number is required.',
            'date_of_birth.required' => 'Date of birth is required.',
            'date_of_birth.before' => 'Date of birth cannot be today or in the future.',
            'gender.required' => 'Gender is required.',
            'tribe.required' => 'Tribe is required.',
            'region.required' => 'Region is required.',
            'district.required' => 'District is required.',
            'ward.required' => 'Ward is required.',
            'street.required' => 'Street is required.',
            'address.required' => 'Address is required.',
            'living_with_family.required' => 'Please specify if the believer is living with family.',
            'other_tribe.required_if' => 'Please specify the tribe name.',
            'family_relationship.required_if' => 'Please select who you are living with.',
            'avatar.image' => 'Avatar must be an image file.',
            'avatar.mimes' => 'Avatar must be a JPEG, PNG, JPG, or GIF file.',
            'avatar.max' => 'Avatar size must not exceed 2MB.',
        ];

        // Validate the request
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Handle avatar upload
            $profilePicturePath = null;
            if ($request->hasFile('avatar')) {
                $profilePicturePath = $request->file('avatar')->store('members/avatars', 'public');
            }

            // Generate unique member ID
            $memberId = Member::generateMemberId();

            // Create member
            $member = Member::create([
                'member_id' => $memberId,
                'full_name' => $request->full_name,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'date_of_birth' => $request->date_of_birth,
                'gender' => $request->gender,
                'nida_number' => $request->nida_number,
                'tribe' => $request->tribe,
                'other_tribe' => $request->other_tribe,
                'region' => $request->region,
                'district' => $request->district,
                'ward' => $request->ward,
                'street' => $request->street,
                'address' => $request->address,
                'living_with_family' => $request->living_with_family,
                'family_relationship' => $request->family_relationship,
                'profile_picture' => $profilePicturePath,
            ]);

            // Get updated total members count
            $totalMembers = Member::count();

            return response()->json([
                'success' => true,
                'message' => "Member registered successfully! Member ID: {$memberId}",
                'member' => $member,
                'totalMembers' => $totalMembers
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while registering the member.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

  public function index(Request $request)
{
    $query = Member::query();

    // Search across key fields
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('full_name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone_number', 'like', "%{$search}%")
              ->orWhere('member_id', 'like', "%{$search}%");
        });
    }

    // Filters
    if ($request->filled('region')) {
        $query->where('region', $request->region);
    }
    if ($request->filled('district')) {
        $query->where('district', $request->district);
    }
    if ($request->filled('ward')) {
        $query->where('ward', $request->ward);
    }
    if ($request->filled('gender')) {
        $query->where('gender', $request->gender);
    }
    if ($request->filled('tribe')) {
        $query->where('tribe', $request->tribe);
    }
    if ($request->filled('living_with_family')) {
        $query->where('living_with_family', $request->living_with_family);
    }

    // Distincts for filter dropdowns
    $regions = Member::distinct()->pluck('region')->filter()->sort()->values();
    $districts = Member::distinct()->pluck('district')->filter()->sort()->values();
    $wards = Member::distinct()->pluck('ward')->filter()->sort()->values();
    $tribes = Member::distinct()->pluck('tribe')->filter()->sort()->values();

    $members = $query->orderBy('created_at', 'desc')->paginate(10);
    $members->appends($request->query());

    if ($request->wantsJson()) {
        return response()->json($members);
    }

    return view('members.view', compact('members', 'regions', 'districts', 'wards', 'tribes'));
}

public function view()
{
    return $this->index(request());
}

public function show(Member $member)
{
    return response()->json($member);
}

public function update(Request $request, Member $member)
{
    $rules = [
        'full_name' => 'sometimes|required|string|max:255',
        'email' => 'sometimes|required|email|max:255',
        'phone_number' => 'sometimes|required|string|max:20',
        'date_of_birth' => 'sometimes|required|date|before:today',
        'gender' => 'sometimes|required|in:male,female',
        'nida_number' => 'nullable|string|max:20',
        'tribe' => 'sometimes|required|string|max:100',
        'other_tribe' => 'nullable|required_if:tribe,Other|string|max:100',
        'region' => 'sometimes|required|string|max:100',
        'district' => 'sometimes|required|string|max:100',
        'ward' => 'sometimes|required|string|max:100',
        'street' => 'sometimes|required|string|max:255',
        'address' => 'sometimes|required|string',
        'living_with_family' => 'sometimes|required|in:yes,no',
        'family_relationship' => 'nullable|required_if:living_with_family,yes|string|max:100',
    ];

    $validated = $request->validate($rules);
    $member->update($validated);
    return response()->json(['success' => true, 'message' => 'Member updated successfully', 'member' => $member]);
}

public function destroy(Member $member)
{
    $member->delete();
    return response()->json(['success' => true, 'message' => 'Member deleted successfully']);
}

public function exportCsv(Request $request)
{
    $filename = 'members_export_'.now()->format('Ymd_His').'.csv';
    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => "attachment; filename=\"{$filename}\"",
    ];

    $callback = function() use ($request) {
        $handle = fopen('php://output', 'w');
        fputcsv($handle, ['Member ID', 'Full Name', 'Phone', 'Email', 'Gender', 'Region', 'District', 'Ward']);

        $query = Member::query();
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhere('member_id', 'like', "%{$search}%");
            });
        }

        $query->orderBy('created_at', 'desc')->chunk(200, function($rows) use ($handle) {
            foreach ($rows as $m) {
                fputcsv($handle, [
                    $m->member_id,
                    $m->full_name,
                    $m->phone_number,
                    $m->email,
                    $m->gender,
                    $m->region,
                    $m->district,
                    $m->ward,
                ]);
            }
        });
        fclose($handle);
    };

    return response()->stream($callback, 200, $headers);
}

}