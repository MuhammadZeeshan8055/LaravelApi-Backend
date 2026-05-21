<?php

namespace App\Http\Controllers;

use App\Http\Controllers\ApiController;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends ApiController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $post = Post::all();

        if(!$post){
            return $this->errorMessage('Posts not found');
        }

        return $this->successResponse($post);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $post = Post::create($request->validated());

        return $this->successResponse($post, '201','Post created successfullys');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $post = Post::find($id);

        if(!$post){
            return $this->errorMessage('Post not found');
        }

        return $this->successResponse($post);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, $id)
    {
        $post = Post::find($id);

        if(!$post){
            return $this->errorMessage('Post not found');
        }

        $post->update($request->validated());

        return $this->successResponse($post, '200', 'Post updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $post = Post::find($id);

        if(!$post){
            return $this->errorMessage('Post not found');
        }

        $post->delete();

        return $this->successResponse(null, '200', 'Post Deleted successfully');

    }
}
