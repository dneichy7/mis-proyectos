<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class NmTipoAhorro
 * 
 * @property int $idTipoAhorro
 * @property string|null $descripcion
 *
 * @package App\Models
 */
class NmTipoAhorro extends Model
{
	protected $table = 'nm_tipo_ahorro';
	protected $primaryKey = 'idTipoAhorro';
	public $timestamps = false;

	protected $fillable = [
		'descripcion'
	];
}
