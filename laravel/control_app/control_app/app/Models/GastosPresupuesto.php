<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class GastosPresupuesto
 * 
 * @property int $IdPresupuestoMensual
 * @property int $idGasto
 *
 * @package App\Models
 */
class GastosPresupuesto extends Model
{
	protected $table = 'gastos_presupuesto';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'IdPresupuestoMensual' => 'int',
		'idGasto' => 'int'
	];
}
