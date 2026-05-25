<?php

namespace App\Models;
use App\Mail\PostStored;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
//use App\Models\Category;

class Post extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function categories()
    {
        return $this->belongsTo('App\Models\Category', 'category_id');
    }
    //protected static function booted(){
      //  static::created(function($post){
        //Mail::to('myo@gmail.com')->send(new PostStored($post));
        //});
   // }
}
