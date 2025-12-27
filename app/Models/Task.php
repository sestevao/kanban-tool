<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = ['content', 'description', 'position', 'priority', 'due_date'];

    public function column()
    {
        return $this->belongsTo(Column::class);
    }
}
