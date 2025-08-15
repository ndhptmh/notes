<?php

namespace App\Http\Middleware;

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Models\Note;
use App\Models\NoteShare;

class CheckNotePermission
{
    public function handle($request, Closure $next)
    {
        $slug = $request->route('note')->slug;
        $note = Note::where('slug', $slug)->first();

        if (!$note) {
            abort(404, 'Note not found.');
        }

        $user = Auth::user();

        if ($note->type === 'public') {
            return $next($request);
        }
        if (!$user) {
            return redirect('/login')->with('error', 'Please log in to access this note.');
        }

        if ($note->type === 'private' && $note->user_id !== $user->id) {
            abort(403, 'This is a private note.');
        }
        if ($note->type === 'share') {
            $isShared = NoteShare::where('note_id', $note->id)
                ->where('user_id', $user->id)
                ->exists();

            if ($note->user_id !== $user->id && !$isShared) {
                abort(403, 'You do not have permission to view this shared note.');
            }
        }

        return $next($request);
    }
}
