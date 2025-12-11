<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class subnote extends Model
{
     protected $fillable = [
        'sub_description',
        'is_checked',
        'note_id',
    ];
    public function Note()
    {
        return $this->belongsTo(Note::class);
    }
}
