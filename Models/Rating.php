<?php
use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $table = 'ratings';
    
    protected $fillable = [
        'code',
        'description'
    ];

    public $timestamps = false;

}