<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Gasto
 * 
 * @property int $idGasto
 * @property int $idTipoGasto
 * @property int $idAreaGasto
 * @property string|null $descripcion
 * @property float|null $monto_fijo
 * @property float|null $monto_real
 * @property string|null $fecha_registro
 *
 * @package App\Models
 */
class Gasto extends Model
{
	protected $table = 'gasto';
	protected $primaryKey = 'idGasto';
	public $timestamps = false;

	protected $casts = [
		'idTipoGasto' => 'int',
		'idAreaGasto' => 'int',
		'monto_fijo' => 'float',
		'monto_real' => 'float'
	];

	protected $fillable = [
		'idTipoGasto',
		'idAreaGasto',
		'descripcion',
		'monto_fijo',
		'monto_real',
		'fecha_registro'
	];
}
