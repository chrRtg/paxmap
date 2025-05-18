<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
//use Spatie\Permission\Traits\HasRoles;

class Pdguild extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'name'
    ];
}
