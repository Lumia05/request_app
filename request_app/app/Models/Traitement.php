<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Traitement
 * 
 * @property string $code
 * @property int $id
 * @property Carbon $date_req
 * @property string $contenu
 * @property string $statut
 * @property int $service
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Rquete $rquete
 *
 * @package App\Models
 */
class Traitement extends Model
{
	protected $table = 'traitement';
	public $incrementing = false;

	protected $casts = [
		'id' => 'int',
		'date_req' => 'datetime',
		'service' => 'int'
	];

	protected $fillable = [
		'date_req',
		'contenu',
		'statut',
		'service'
	];

	public function rquete()
	{
		return $this->belongsTo(Rquete::class, 'code');
	}

	public function service()
	{
		return $this->belongsTo(Service::class, 'service');
	}
}
