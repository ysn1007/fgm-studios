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

    public function formattedDuration(): ?string
    {
        if ($this->duration_seconds === null) {
            return null;
        }

        $totalSeconds = max(0, (int) $this->duration_seconds);
        $minutes = intdiv($totalSeconds, 60);
        $seconds = $totalSeconds % 60;

        return sprintf('%02d:%02d', $minutes, $seconds);
    }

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