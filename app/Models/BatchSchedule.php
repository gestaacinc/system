<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BatchSchedule extends Model
{
    use HasFactory;
    protected $fillable = ['batch_id', 'schedule_date'];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }
}