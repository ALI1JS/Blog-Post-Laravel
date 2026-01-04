<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;


class auth extends Controller
{
    public function signup(Request $req)
    {

        $email = $req->input("email");
        $password = $req->input("password");
        $name = $req->input("name");


        if (!$name) {
            return response()->json(['message' => 'Name is required'], 400);
        }


        if ($req->hasFile('avatar')) {

            $file = $req->file('avatar');
            $path = $file->store("avatars", "public");

            $fullPath = "storage/app/public/" . $path;
        }


        $isExist = User::where("email", $email)->first();
        if ($isExist)
            return response()->json(
                ["message" => "Email ALready Exist Try To Login"],
                400
            );


        $user = User::create([
            'email' => $email,
            'password' => $password,
        ]);

        $user->profile()->create([
            'name' => $name,
            'avatar' => $fullPath,
        ]);


        return response()->json([
            'message' => 'Created Account Successfully',
            "user" => [
                "id" => $user->id,
                "email" => $user->email,
                "name" => $user->profile->name,
                "avatar" => $user->profile->avatar,
                "created_at" => $user->created_at,
                "updated_at" => $user->updated_at
            ],
        ]);
    }


    public function login(Request $req)
    {

        $email = $req->input("email");
        $password = $req->input("password");



        $user = User::where("email", $email)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            return response()->json([
                "message" => "Invalid Email or Password",
            ], Response::HTTP_UNAUTHORIZED);
        }

        $user->tokens()->delete();
        $token = $user->createToken('auth_token', ['*'], Carbon::now()->addDays(1))->plainTextToken;

        return response()->json([
            "message" => "Login Successfully",
            "token" => $token,
            "user" => [
                "id" => $user->id,
                "email" => $user->email
            ]
        ], Response::HTTP_OK);
    }


    public function changePassword(Request $req)
    {
        $user = $req->user();
        $newPassword = $req->input("password");


        $user->password = Hash::make($newPassword);
        $user->save();

        return response()->json([
            "message" => "Change Sucessfully",
            "user" => [
                "id" => $user->id,
                "email" => $user->email
            ]
        ], Response::HTTP_OK);
    }
}
