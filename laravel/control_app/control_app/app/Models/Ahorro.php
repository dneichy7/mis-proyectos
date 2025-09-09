<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Ahorro
 * 
 * @property int $idAhorro
 * @property string|null $descripcion
 * @property float|null $monto_fijo
 * @property float|null $monto_real
 * @property Carbon|null $fecha_registro
 * @property int $idTipoAhorro
 *
 * @package App\Models
 */
class Ahorro extends Model
{
	protected $table = 'ahorro';
	protected $primaryKey = 'idAhorro';
	public $timestamps = false;

	protected $casts = [
		'monto_fijo' => 'float',
		'monto_real' => 'float',
		'fecha_registro' => 'datetime',
		'idTipoAhorro' => 'int'
	];

	protected $fillable = [
		'descripcion',
		'monto_fijo',
		'monto_real',
		'fecha_registro',
		'idTipoAhorro'
	];
}
