<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Service
 * 
 * @property int $id
 * @property string $label
 * @property string $description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Personnel[] $personnels
 * @property Collection|Traitement[] $traitements
 *
 * @package App\Models
 */
class Service extends Model
{
	protected $table = 'service';

	protected $fillable = [
		'label',
		'description'
	];

	public function personnels()
	{
		return $this->hasMany(Personnel::class, 'id');
	}

	public function traitements()
	{
		return $this->hasMany(Traitement::class, 'service');
	}
}
