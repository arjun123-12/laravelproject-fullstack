<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    public $fillable = ["fullname", "phone", "email", "password", "address"];
}
