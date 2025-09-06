<?php
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $table = 'categories';
    
    protected $fillable = [
        'name',
    ];

    public $timestamps = false;
}