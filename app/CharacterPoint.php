<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CharacterPoint extends Model
{
    protected $guarded = [];

    public function character()
    {
        return $this->belongsTo(User::class, 'character_id', 'id');
    }

    public function contestant()
    {
        return $this->belongsTo(Employee::class, 'candidate_id', 'id');
    }

    public function calculateTotal()
    {
        $sum = (float) $this->punctuality
            + (float) $this->respect_instructions
            + (float) $this->teamwork
            + (float) $this->tidiness
            + (float) $this->initiative_leadership;
        $this->total = round($sum, 2);
        return $this->total;
    }
}
