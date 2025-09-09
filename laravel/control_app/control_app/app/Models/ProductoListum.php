<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ProductoListum
 * 
 * @property int $idListaCompra
 * @property int $idProducto
 * @property int|null $cantidad_estimada
 * @property int|null $cantidad_real
 * @property float|null $precio_real
 *
 * @package App\Models
 */
class ProductoListum extends Model
{
	protected $table = 'producto_lista';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'idListaCompra' => 'int',
		'idProducto' => 'int',
		'cantidad_estimada' => 'int',
		'cantidad_real' => 'int',
		'precio_real' => 'float'
	];

	protected $fillable = [
		'cantidad_estimada',
		'cantidad_real',
		'precio_real'
	];
}
