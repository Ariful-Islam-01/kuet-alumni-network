<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class KnowledgePost
 *
 * Represents an informational article, research, or blog post created by an alumnus.
 *
 * @property int $id
 * @property int $user_id
 * @property string $category
 * @property string $title
 * @property string $content
 * @property string|null $thumbnail
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @package App\Models
 */
class KnowledgePost extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'category',
        'title',
        'content',
        'thumbnail',
        'status',
    ];

    /**
     * Get the user (alumni or administrator) who created the post.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        // A knowledge post belongs to an author user.
        return $this->belongsTo(User::class, 'user_id');
    }
}
