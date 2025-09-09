<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Rol
 * 
 * @property int $IdRol
 * @property float|null $descripcion
 * @property Carbon|null $fecha_creado
 * @property Carbon|null $fecha_eliminado
 *
 * @package App\Models
 */
class Rol extends Model
{
	protected $table = 'rol';
	protected $primaryKey = 'IdRol';
	public $timestamps = false;

	protected $casts = [
		'descripcion' => 'float',
		'fecha_creado' => 'datetime',
		'fecha_eliminado' => 'datetime'
	];

	protected $fillable = [
		'descripcion',
		'fecha_creado',
		'fecha_eliminado'
	];
}
