<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Rquete
 * 
 * @property string $code
 * @property string $objet
 * @property string $description
 * @property string $preuve
 * @property string $matricule
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Etudiant $etudiant
 * @property Collection|Traitement[] $traitements
 *
 * @package App\Models
 */
class Rquete extends Model
{
	protected $table = 'rquete';
	protected $primaryKey = 'code';
	public $incrementing = false;

	protected $fillable = [
		'objet',
		'description',
		'preuve',
		'matricule'
	];

	public function etudiant()
	{
		return $this->belongsTo(Etudiant::class, 'matricule');
	}

	public function traitements()
	{
		return $this->hasMany(Traitement::class, 'code');
	}
}
