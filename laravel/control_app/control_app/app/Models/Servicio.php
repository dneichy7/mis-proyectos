<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Servicio
 * 
 * @property int $idServicio
 * @property string|null $descripción
 * @property Carbon|null $fecha_creado
 * @property Carbon|null $fecha_cerrado
 * @property int $idTipoServicio
 *
 * @package App\Models
 */
class Servicio extends Model
{
	protected $table = 'servicio';
	protected $primaryKey = 'idServicio';
	public $timestamps = false;

	protected $casts = [
		'fecha_creado' => 'datetime',
		'fecha_cerrado' => 'datetime',
		'idTipoServicio' => 'int'
	];

	protected $fillable = [
		'descripción',
		'fecha_creado',
		'fecha_cerrado',
		'idTipoServicio'
	];
}
