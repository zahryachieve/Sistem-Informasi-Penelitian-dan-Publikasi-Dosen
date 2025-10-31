<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Research extends Model
{
    use HasFactory;

  protected $table = 'researches';
protected $fillable = [
'user_id', 'judul', 'abstrak', 'anggota', 'tahun', 'status'
];


public function files()
{
return $this->hasMany(ResearchFile::class);
}
}
