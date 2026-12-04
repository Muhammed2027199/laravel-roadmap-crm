<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
       use SoftDeletes, HasFactory;

       protected $fillable = [
              'name',
              'email',
              'phone',
              'is_active'
       ];

       public function projects(): HasMany
       {
              return $this->hasMany(Project::class);
       }

       public function scopeActive(Builder $query): Builder
       {
              return $query->where('is_active', true);
       }
       public function scopeInactive(Builder $query): Builder
       {
              return $query->where('is_active', false);
       }
}
