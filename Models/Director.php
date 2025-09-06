<?php
use Illuminate\Database\Eloquent\Model;

class Director extends Model
{
    protected $table = 'directors';
    
    protected $fillable = [
        'name',
    ];

    public $timestamps = false;

    public function shows(){
        return $this->belongsToMany(Show::class,'show_director','director_id','show_id');
    }
}