<?php

namespace App\Http\Controllers;

use App\Http\Requests\MemberUpdateRequest;
use App\Http\Resources\MemberResource;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MemberController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $member = Member::where('email', $credentials['email'])->first();

        if (! $member || $member->role !== 'admin' || ! Hash::check($credentials['password'], $member->password)) {
            return response()->json([
                'message' => 'Invalid credentials',
            ], 401);
        }

        $token = $member->createToken('admin | API', ['admin'])->plainTextToken;

        return response()->json([
            'message' => 'Token created successfully',
            'token'   => $token,
        ], 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'given_name'  => 'required|max:255',
            'family_name' => 'required_unless:role,admin|nullable|max:255',
            'phone'       => 'required_unless:role,admin|nullable|max:255|unique:members,phone',
            'email'       => 'required|email|max:255|unique:members,email',
            'password'    => 'required_if:role,admin|nullable|min:6',
            'role'        => 'sometimes|in:admin,customer',
        ]);

        $data['password'] = Hash::make($data['password'] ?? Str::random(12));

        $member = Member::create($data);
        $member->refresh();

        return response()->json([
            'message' => 'Member created successfully',
            'data'    => new MemberResource($member),
        ], 201);
    }

    public function show(Member $member)
    {
        return response()->json([
            'message' => 'Member has been fetched',
            'data'    => new MemberResource($member),
        ]);
    }

    public function update(MemberUpdateRequest $request, Member $member)
    {
        $data = $request->validated();

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $member->update($data);

        return response()->json([
            'message' => 'Member updated successfully',
            'data'    => new MemberResource($member),
        ]);
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return response()->json([
            'message' => 'Member deleted successfully',
            'data'    => new MemberResource($member),
        ]);
    }
}
