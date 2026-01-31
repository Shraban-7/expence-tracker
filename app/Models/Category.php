<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    const TYPE_EXPENSE = 0;
    const TYPE_INCOME = 1;

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
