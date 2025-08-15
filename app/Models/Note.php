<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Note extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'content',
        'type',
        'slug',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sharedUsers()
    {
        return $this->hasMany(NoteShare::class, 'note_id');
    }

    public function noteComment()
    {
        return $this->hasMany(NoteComment::class, 'note_id')->whereNull('parent_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($note) {
            $note->slug = static::generateUniqueSlug($note->title);
        });

        static::updating(function ($note) {
            if ($note->isDirty('title')) {
                $note->slug = static::generateUniqueSlug($note->title, $note->id);
            }
        });
    }

    private static function generateUniqueSlug($title, $id = null)
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;

        $count = 1;
        while (static::where('slug', $slug)->when($id, fn($q) => $q->where('id', '!=', $id))->exists()) {
            $slug = "{$originalSlug}-{$count}";
            $count++;
        }

        return $slug;
    }
}
