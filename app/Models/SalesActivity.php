<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesActivity extends Model
{
    protected $table = 'sales_activities';

    protected $fillable = ['account', 'kind', 'on_date', 'summary'];

    protected $casts = ['on_date' => 'date'];
}
