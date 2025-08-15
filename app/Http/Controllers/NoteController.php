<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\User;
use App\Models\NoteShare;
use Illuminate\Http\Request;
use DataTables;
use Carbon\Carbon;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function dashboard()
    {
        $userId = auth()->user()->id;

        $params['notes'] = Note::where(function($query) use ($userId) {
            $query->where('type', 'public') 
                ->orWhere('user_id', $userId)
                ->orWhereHas('sharedUsers', function($q) use ($userId) {
                    $q->where('user_id', $userId);
                });
        })->get();

        return view('home')->with($params);
    }



    public function index()
    {
        return view('note.index');
    }

    public function table(){
        $data = Note::where('user_id', auth()->user()->id);

        return DataTables::of($data)
            ->addColumn('column_created_at', function($item){
                return Carbon::parse($item->created_at)->format('d F Y H:i:s');
            })
            ->addColumn('column_action', function($item){
                return '
                    <div style="display: flex; align-items: center;">
                        <a href="'.route('notes.edit', $item->id).'"> 
                            <button class="btn btn-info btn-sm m-r-5">
                                <i class="fa fa-search-plus"></i> detail
                            </button>
                        </a>
                        <form action="' . route('notes.destroy', $item->id) . '" onsubmit="return confirm(\'Delete this data?\')" method="POST" style="margin-left: 5px; float: left;">
                            ' . csrf_field() . '
                            ' . method_field("DELETE") . '
                            <button type="submit" class="btn btn-danger btn-sm m-r-5">
                                <i class="fa fa-trash"></i> delete
                            </button>
                        </form>
                    </div>
                ';
            })
            ->rawColumns(['column_created_at', 'column_action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $params['users'] = User::where('id', '!=', auth()->user()->id)->get();
        return view('note.create')->with($params);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'type'    => 'required|in:private,share,public',
            'share_users' => 'nullable|array',
            'share_users.*' => 'exists:users,id'
        ]);

        $note = Note::create([
            'user_id' => auth()->user()->id,
            'title'   => $request->title,
            'content' => $request->content,
            'type'    => $request->type,
        ]);

        // If type is share, save shared users
        if ($request->type === 'share' && !empty($request->share_users)) {
            foreach ($request->share_users as $userId) {
                NoteShare::create([
                    'note_id' => $note->id,
                    'user_id' => $userId
                ]);
            }
        }

        return response()->json(['message' => 'Note created successfully']);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Note  $note
     * @return \Illuminate\Http\Response
     */
    public function show(Note $note)
    {
        $params['note']         = $note;
        return view('note.detail')->with($params);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Note  $note
     * @return \Illuminate\Http\Response
     */
    public function edit(Note $note)
    {
        $params['users'] = User::where('id', '!=', auth()->user()->id)->get();
        $params['sharedUserIds'] = $note->sharedUsers->pluck('id')->toArray();;
        $params['note']         = $note;
        return view('note.edit')->with($params);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Note  $note
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Note $note)
    {
        if ($note->user_id !== auth()->user()->id) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
            'type'    => 'required|in:private,share,public',
            'share_users' => 'nullable|array',
            'share_users.*' => 'exists:users,id'
        ]);

        $note->update([
            'title'   => $request->title,
            'content' => $request->content,
            'type'    => $request->type,
        ]);

        NoteShare::where('note_id', $note->id)->delete();
        if ($request->type === 'share' && !empty($request->share_users)) {
            foreach ($request->share_users as $userId) {
                NoteShare::create([
                    'note_id' => $note->id,
                    'user_id' => $userId
                ]);
            }
        }

        return response()->json(['message' => 'Note updated successfully']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Note  $note
     * @return \Illuminate\Http\Response
     */
    public function destroy(Note $note)
    {
        $note = Note::findOrFail($id);

        if ($note->user_id !== auth()->user()->id) {
            abort(403, 'Unauthorized');
        }

        $note->delete();
        return response()->json(['message' => 'Note deleted successfully']);
    }
}
