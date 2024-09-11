<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tournament extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    public function participants()
    {
        return $this->hasMany(Participant::class);
    }

    public function disqualifications()
    {
        return $this->hasMany(Disqualification::class);
    }

}
