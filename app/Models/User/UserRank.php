<?php

namespace App\Models\User;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['rank', 'name', 'default'])]
class UserRank extends Model
{
    protected $table = 'user_rank';
	public $timestamps = false;
}
