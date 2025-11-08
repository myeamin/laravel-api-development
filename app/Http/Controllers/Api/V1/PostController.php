<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        //
        /*  return response()->json(
            [
                'id' => 1,
                'name' => 'Md. Yeamin'
            ]
        )->setStatusCode(201); */

        /* return response()->json([
            'message' => 'Test message',
            'data' => [
                'id' => 1,
                'name' => 'Md. Yeamin'
            ]
        ], 201)
            ->header('version', '1.0')
            ->header('source', 'CpdeDharaIT'); */

        // return response()->json([
        //     [
        //         'id' => 1,
        //         'title' => 'His mother had always taught him',
        //         'body' => "His mother had always taught him not to ever think of himself as better than others. He'd tried to live by this motto. He never looked down on those who were less fortunate or who had less money than him. But the stupidity of the group of people he was talking to made him change his mind."

        //     ]
        // ], 200);

        $posts = Post::with('user')->get();
        // return response()->json($posts, 200);
        return PostResource::collection($posts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(/*Request $request*/StorePostRequest $request)
    {
        //

        // $data = $request->all();
        //  $data = $request->only('title', 'body');

        /* User::create([
            "name" => "Md. Yeamin",
            "email" => "abc@gmail.com",
            "password" => 12345678
        ]); */

        /* $data = $request->validate([
            "title" => "required|string|min:2",
            "body" => ["required", "string", "min:2"]
        ]); */
        $data = $request->validated();
        $data["user_id"] = 2;

        $post = Post::create($data);
        return response()->json(new PostResource($post), 201);;
    }

    /**
     * Display the specified resource.
     */
    public function show(/*string $id*/Post $post)
    {
        //

        //  $post = Post::find($id);
        //   $post = Post::findOrFail($id);

        //    return response()->json([
        //         'id' => 1,
        //         'title' => 'His mother had always taught him',
        //         'body' => "His mother had always taught him not to ever think of himself as better than others. He'd tried to live by this motto. He never looked down on those who were less fortunate or who had less money than him. But the stupidity of the group of people he was talking to made him change his mind."
        //     ], 200);

        return response()->json(new PostResource($post), 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, /*string $id*/ Post $post)
    {
        //

        $data = $request->validate([
            "title" => "required|string|min:2",
            "body" => ["required", "string", "min:2"]
        ]);

        $post->update($data);

        return new PostResource($post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(/*string $id*/Post $post)
    {
        //
        $post->delete();
        return response()->noContent();
    }
}
