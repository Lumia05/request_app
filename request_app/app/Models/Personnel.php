<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Personnel
 * 
 * @property string $code_pers
 * @property string $nom_pers
 * @property string $login_pers
 * @property string $email_pers
 * @property string $pwd_pers
 * @property int $id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Service $service
 *
 * @package App\Models
 */
class Personnel extends Model
{
	protected $table = 'personnel';
	protected $primaryKey = 'code_pers';
	public $incrementing = false;

	protected $casts = [
		'id' => 'int'
	];

	protected $fillable = [
		'nom_pers',
		'login_pers',
		'email_pers',
		'pwd_pers',
		'id'
	];

	public function service()
	{
		return $this->belongsTo(Service::class, 'id');
	}
}
