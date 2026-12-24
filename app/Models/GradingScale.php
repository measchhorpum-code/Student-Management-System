<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradingScale extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;
    protected $fillable=['name','minimum_percentage','maximum_percentage','grade','remark'];
}
