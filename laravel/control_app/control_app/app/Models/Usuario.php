<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Usuario
 * 
 * @property int $IdUsuario
 * @property float|null $nombre
 * @property float|null $apellido1
 * @property float|null $apellido2
 * @property Carbon|null $fecha_creado
 * @property Carbon|null $fecha_eliminado
 * @property int $IdRol
 *
 * @package App\Models
 */
class Usuario extends Model
{
	protected $table = 'usuario';
	protected $primaryKey = 'IdUsuario';
	public $timestamps = false;

	protected $casts = [
		'nombre' => 'float',
		'apellido1' => 'float',
		'apellido2' => 'float',
		'fecha_creado' => 'datetime',
		'fecha_eliminado' => 'datetime',
		'IdRol' => 'int'
	];

	protected $fillable = [
		'nombre',
		'apellido1',
		'apellido2',
		'fecha_creado',
		'fecha_eliminado',
		'IdRol'
	];
}
