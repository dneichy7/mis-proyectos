<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class NmTipoGasto
 * 
 * @property int $idTipoGasto
 * @property string|null $descripcion
 * @property int|null $tiene_monto_fijo
 *
 * @package App\Models
 */
class NmTipoGasto extends Model
{
	protected $table = 'nm_tipo_gasto';
	protected $primaryKey = 'idTipoGasto';
	public $timestamps = false;

	protected $casts = [
		'tiene_monto_fijo' => 'int'
	];

	protected $fillable = [
		'descripcion',
		'tiene_monto_fijo'
	];
}
