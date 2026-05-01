<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
	// CRUD operation => Create, Read, Update, Delete

	// read 
	public function index()
	{
		$post = Post::all(); // retrieve all available data from the database
		return response()->json([
			'message' => 'successfully collected all available data!',
			'post' => $post,
		]);
	}

	// create
	public function store(Request $request)
	{
		$request->validate([
			'title' => 'required',
			'image' => 'required|image|mimes:jpg,png,jpeg|max:2048',
			'user_id' => 'required|exists:users,id'
		]);

		// get data from client
		$data = $request->all();

		if ($request->hasFile('image')) {
			$path = $request->file('image')->store('images', 'public');
			$data['image_url'] = $path;
		}

		$post = Post::create($data);

		return response()->json([
			'message' => 'post created successfully!',
			'post' => $post,
		]);
	}

	// update 
	public function update(Request $request, $id)
	{
		$post = Post::find($id);

		if (!$post) {
			return response()->json([
				'message' => 'post not found',
				'success' => false,
			], 404);
		}

		$data = $request->all();

		// delete old image before overwrite new image on it 
		if ($request->hasFile('image')) {
			if ($post->image_url) {
				$oldPath = $post->image_url;
				if (Storage::disk('public')->exists($oldPath)) {
					Storage::disk('public')->delete($oldPath);
				}
			}

			$path = $request->file('image')->store('images', 'public');
			$data['image_url'] = $path;
		}

		$post->update();

		return response()->json([
			'message' => 'post updated successfully!',
			'success' => true,
		]);
	}

	// delete
	public function destroy($id)
	{
		$post = Post::find($id);

		if (!$post) {
			return response()->json([
				'message' => 'post not found',
			], 404);
		}

		if ($post->image_url) {
			$path = $post->image_url;
			Storage::disk('public')->delete($path);
		}

		$post->delete();

		return response()->json([
			'message' => 'post deleted successfully!',
		]);
	}
}
