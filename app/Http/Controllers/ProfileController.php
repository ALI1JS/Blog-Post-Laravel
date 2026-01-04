<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{


    public function get(Request $req)
    {
        $user = $req->user();

        return response()->json([
            "profile" => [
                "id" => $user->id,
                "email" => $user->email,
                "name" => $user->profile->name,
                "avatar" => $user->profile->avatar,
                "created_at" => $user->created_at,
                "updated_at" => $user->updated_at
            ],
        ]);
    }

    public function update(Request $req)
    {
        $user = $req->user();


        $profile = $user->profile ?? $user->profile()->create([]);

         
        if ($req->filled('name')) {
            $profile->name = $req->input('name');
        }

       
        if ($req->hasFile('avatar')) {


            if ($profile->avatar && Storage::disk('public')->exists($profile->avatar)) {
                Storage::disk('public')->delete($profile->avatar);
            }

            $path = $req->file('avatar')->store('avatars', 'public');
            $profile->avatar = $path;
        }

        $profile->save();

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $profile->only('name', 'avatar')
        ]);
    }

}
