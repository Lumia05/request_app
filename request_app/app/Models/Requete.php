<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Requete extends Model
{
    protected $table = 'rquete';
    protected $primarykey = 'code';
    public $incrementing = 'false';
    public $timestamps = 'true';

    protected $fillable = [
        'code',
        'objet',
        'preuve',
        'description',
        'matricule',
    ];
    public function etudiant(){
        return $this->belongsTo(Etudiant::class,"matricule");// retourne l'etudiant appartenant à se matricule 
    }
    
}
