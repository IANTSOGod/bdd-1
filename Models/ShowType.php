<?php
use Illuminate\Database\Eloquent\Model;

class ShowType extends Model
{
    protected $table = 'show_types';
    
    protected $fillable = [
        'name',
    ];

    public $timestamps = false;
}