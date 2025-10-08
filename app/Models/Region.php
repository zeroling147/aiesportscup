<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Region extends Model
{
    use HasFactory,SoftDeletes;
    
    protected $fillable = ['name', 'description'];
    
    public function regionShortInfo($id)
    {
      return $this->select(['id','name'])->where('id',$id)->first();

    }

}
