<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    // campos que se pueden llenar masivamente
    protected $fillable = ['name','description'];

    // una categoria tiene muchos productos
    public function Products(): HasMany
    {
        return $this-> hasMany(product::class);
    }
}
