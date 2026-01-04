<?php

namespace App\Http\Controllers;


use App\Http\Requests\Post\CreatePostRequest;
use App\Http\Requests\Post\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\Request;
use Storage;

class PostController extends Controller
{

    public function create(CreatePostRequest $req)
    {
        $data = $req->validated();
        $user = $req->user();
        $coverPath = null;

        if ($req->hasFile("cover")) {
            $coverPath = $req->file("cover")->store("posts", "public");
        }

        $post = Post::create([
            "title" => $data["title"],
            "body" => $data["body"],
            "user_id" => $user->id,
            "cover" => $coverPath
        ]);

        return [
            "message" => "Post Created Sucessfully",
            "code" => 201,
            "data" => $post
        ];
    }

    public function update(UpdatePostRequest $req)
    {

        $validated = $req->validated();
        $postId = $req->route('id');
        $coverPath = null;


        $post = Post::where('id', $postId)->first();
        if (!$post) {
            return response()->json([
                "message" => "Not Found"
            ], 404);

        }


        $post->title = $validated["title"] ?? $post->title;
        $post->body = $validated["body"] ?? $post->body;

        if ($req->hasFile('cover')) {
            $coverPath = $req->file('cover')->store('posts', 'public');

            if ($post->cover && Storage::disk('public')->exists($post->cover)) {
                Storage::disk("public")->delete($post->cover);
            }

            $post->cover = $coverPath;
        }

        $post->save();


        return response()->json([
            "message" => "Updated Sucessfully",
            "post" => $post
        ]);
    }

    public function delete(Request $req)
    {
        $userId = $req->user()->id;
        $postId = $req->route('id');


        $post = Post::where(['user_id' => $userId, 'id' => $postId])->first();


        if (!$post) {

            return response()->json([
                'message' => 'Post not found'
            ], 404);
        }


        if ($post->cover && Storage::disk('public')->exists($post->cover)) {
            Storage::disk('public')->delete($post->cover);
        }

        $post->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ], 200);
    }

    public function getAll(Request $req)
    {
        $userId = $req->user()->id;

        $posts = Post::where('user_id', $userId)->get();

        return response()->json([
            "posts" => $posts
        ], 200);
    }

    public function get(Request $req)
    {
        $postId = $req->route('id');

        $post = Post::where('id', $postId)->first();

        if (!$post) {
            return response()->json([
                "message" => "Not Found"
            ], 404);
        }

        return response()->json([
            "post" => $post
        ], 200);
    }

    public function getAllForAll(Request $req)
    {
        $limit = $req->query('limit', 10);

        $posts = Post::paginate($limit);

        return response()->json([
            'posts' => $posts->items(),
            'pagination' => [
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage(),
                'per_page' => $posts->perPage(),
                'total' => $posts->total(),
            ]
        ], 200);
    }

    public function search(Request $req)
    {
        $limit = $req->query('limit', 10);
        $query = $req->query('query');

        $posts = Post::where('title', 'LIKE', "%{$query}%")
            ->orWhere('body', 'LIKE', "%{$query}%")
            ->orderBy("created_at", "desc")
            ->paginate($limit);

            
        return response()->json([
            'posts' => $posts->items(),
            'pagination' => [
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage(),
                'per_page' => $posts->perPage(),
                'total' => $posts->total(),
            ]
        ], 200);
    }

}
