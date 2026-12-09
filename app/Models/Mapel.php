<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    protected $table = 'tbl_mapel';

    protected $primaryKey = 'id';

    protected $fillable = [
        'nama_mapel'
    ];
}
