<?php

namespace Iaa\Chat\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'is_group',
        'metadata',
    ];

    protected $casts = [
        'is_group' => 'boolean',
        'metadata' => 'array',
    ];

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(config('chat.user_model'))
            ->withPivot(['role', 'joined_at'])
            ->withTimestamps()
            ->as('membership');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }
}


