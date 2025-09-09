<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Recetum
 * 
 * @property int $idReceta
 * @property string|null $descripcion
 * @property float|null $tiempo_duracion
 * @property string|null $tipo_coccion
 * @property string|null $proceso_preparacion
 * @property string|null $ruta_media
 *
 * @package App\Models
 */
class Recetum extends Model
{
	protected $table = 'receta';
	protected $primaryKey = 'idReceta';
	public $timestamps = false;

	protected $casts = [
		'tiempo_duracion' => 'float'
	];

	protected $fillable = [
		'descripcion',
		'tiempo_duracion',
		'tipo_coccion',
		'proceso_preparacion',
		'ruta_media'
	];
}
