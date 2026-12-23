<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use app\Models\Release;

class Track extends Model
{

    use HasFactory;

    protected $fillable = [
        'release_id',
        'title',
        'duration_seconds',
        'preview_path',
        'master_path',
        'price_cents',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'duration_seconds' => 'integer',
            'price_cents' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function release():BelongsTo  
    {
        return $this->belongsTo(Release::class);
    }


}