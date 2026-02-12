<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Etudiant
 * 
 * @property string $matricule
 * @property string $nom
 * @property string|null $prenom,255
 * @property string $sexe
 * @property string $email
 * @property string|null $telephone
 * @property string $login
 * @property string $password
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Rquete[] $rquetes
 *
 * @package App\Models
 */
class Etudiant extends Model
{
	protected $table = 'etudiant';
	protected $primaryKey = 'matricule';
	public $incrementing = false;

	protected $hidden = [
		'password'
	];

	protected $fillable = [
		'nom',
		'prenom,255',
		'sexe',
		'email',
		'telephone',
		'login',
		'password'
	];

	public function rquetes()
	{
		return $this->hasMany(Rquete::class, 'matricule');
	}
}
