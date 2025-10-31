<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchFile extends Model
{
    use HasFactory;

  protected $table = 'research_files';
protected $fillable = ['research_id', 'type', 'file_path'];


public function research()
{
return $this->belongsTo(Research::class);
}
}
