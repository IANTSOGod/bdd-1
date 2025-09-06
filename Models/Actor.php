<?php
use Illuminate\Database\Eloquent\Model;

class Actor extends Model
{
    protected $table = 'actors';
    
    protected $fillable = [
        'name',
    ];

    public $timestamps = false;
}