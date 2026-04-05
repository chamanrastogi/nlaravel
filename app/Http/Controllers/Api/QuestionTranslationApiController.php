<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\QuestionTranslation;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class QuestionTranslationApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $question_translations = QuestionTranslation::latest()->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $question_translations,
        ], Response::HTTP_OK);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            // Add your validation rules here based on generator config
            'name' => 'required|string|max:255',
        ]);

        $item = QuestionTranslation::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'QuestionTranslation created successfully',
            'data' => $item,
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $item = QuestionTranslation::find($id);

        if (! $item) {
            return response()->json(['success' => false, 'message' => 'Not found'], 404);
        }

        return response()->json(['success' => true, 'data' => $item]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $item = QuestionTranslation::findOrFail($id);
        $item->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'QuestionTranslation updated successfully',
            'data' => $item,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $item = QuestionTranslation::findOrFail($id);
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'QuestionTranslation deleted successfully',
        ]);
    }
}
