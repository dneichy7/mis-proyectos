<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Producto
 * 
 * @property int $idProducto
 * @property string|null $descripción
 * @property Carbon|null $fecha_creado
 * @property Carbon|null $fecha_cerrado
 * @property int $idTtipoProducto
 *
 * @package App\Models
 */
class Producto extends Model
{
	protected $table = 'producto';
	protected $primaryKey = 'idProducto';
	public $timestamps = false;

	protected $casts = [
		'fecha_creado' => 'datetime',
		'fecha_cerrado' => 'datetime',
		'idTtipoProducto' => 'int'
	];

	protected $fillable = [
		'descripción',
		'fecha_creado',
		'fecha_cerrado',
		'idTtipoProducto'
	];
}
