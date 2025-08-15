<?php

namespace App\Http\Controllers;

use App\Models\NoteComment;
use Illuminate\Http\Request;

class NoteCommentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $id)
    {
        $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $comment = NoteComment::create([
            'comment' => $request->comment,
            'user_id' => auth()->id(),
            'note_id' => $id,
        ]);

        return back()->with('success', 'Comment created successfully.');
    }

    public function storeReply(Request $request, $id)
    {
        $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $comment = NoteComment::create([
            'comment' => $request->comment,
            'user_id' => auth()->id(),
            'note_id' => $id,
            'parent_id' => $request->parent_id,
        ]);

        return back()->with('success', 'Reply created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\NoteComment  $noteComment
     * @return \Illuminate\Http\Response
     */
    public function show(NoteComment $noteComment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\NoteComment  $noteComment
     * @return \Illuminate\Http\Response
     */
    public function edit(NoteComment $noteComment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\NoteComment  $noteComment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, NoteComment $noteComment)
    {
        if ($noteComment->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $noteComment->update([
            'content' => $request->content,
            'note_id' => $request->note_id,
        ]);

        return response()->json(['message' => 'Comment updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\NoteComment  $noteComment
     * @return \Illuminate\Http\Response
     */
    public function destroy(NoteComment $noteComment)
    {
        if ($noteComment->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $noteComment->delete();

        return response()->json(['message' => 'Comment deleted successfully']);
    }
}
