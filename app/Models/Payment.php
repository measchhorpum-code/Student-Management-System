<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;
    protected $fillable=['reference','student_fee_id','amount','payment_method','status','paid_at','notes'];
    protected function casts(): array { return ['paid_at'=>'datetime']; }
}
