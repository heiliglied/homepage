<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['email', 'token'])]
class PasswordResets extends Model
{
    protected $table = 'password_reset_tokens';
	//public $timestamps = false;
	const UPDATED_AT = null;
	public $primaryKey = 'email';
	
}