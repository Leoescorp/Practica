<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    protected $table = 'documento';
    protected $primaryKey = 'ID_TD';
    public $timestamps = false;

    protected $fillable = ['Documento'];
}
