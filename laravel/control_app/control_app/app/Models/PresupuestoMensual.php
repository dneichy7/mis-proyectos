<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PresupuestoMensual
 * 
 * @property int $IdPresupuestoMensual
 * @property float|null $ingreso
 * @property float|null $diezmo
 * @property float|null $ofrenda
 * @property Carbon|null $fecha_registro
 *
 * @package App\Models
 */
class PresupuestoMensual extends Model
{
	protected $table = 'presupuesto_mensual';
	protected $primaryKey = 'IdPresupuestoMensual';
	public $timestamps = false;

	protected $casts = [
		'ingreso' => 'float',
		'diezmo' => 'float',
		'ofrenda' => 'float',
		'fecha_registro' => 'datetime'
	];

	protected $fillable = [
		'ingreso',
		'diezmo',
		'ofrenda',
		'fecha_registro'
	];
}
