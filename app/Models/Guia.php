<?php

namespace App\Models;

use Database\Factories\GuiaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['nombre', 'telefono'])]
class Guia extends Model
{
    /** @use HasFactory<GuiaFactory> */
    use HasFactory;

    protected $table = 'guias';

   
}
