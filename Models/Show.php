<?php
require_once __DIR__.'../../Models/ShowType.php';

use Illuminate\Database\Eloquent\Model;


class Show extends Model
{
    protected $table = 'shows';
    
    protected $fillable = [
        'show_id',
        'title',
        'release_date',
        'duration',
        'description',
        'rating_id',
        'type_id'
    ];

    public $timestamps = false;

    public function rating()
    {
        return $this->belongsTo(Rating::class, 'rating_id');
    }

    public function type()
    {
        return $this->belongsTo(ShowType::class, 'type_id');
    }

    public function countries()
    {
        return $this->belongsToMany(Country::class, 'show_country', 'show_id', 'country_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Categorie::class, 'show_category', 'show_id', 'category_id');
    }

    public function actors()
    {
        return $this->belongsToMany(Actor::class, 'show_cast', 'show_id', 'actor_id');
    }

    public function directors()
    {
        return $this->belongsToMany(Director::class, 'show_director', 'show_id', 'director_id');
    }

}