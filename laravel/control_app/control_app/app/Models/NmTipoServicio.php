<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class NmTipoServicio
 * 
 * @property int $idTipoServicio
 * @property string|null $descripcion
 *
 * @package App\Models
 */
class NmTipoServicio extends Model
{
	protected $table = 'nm_tipo_servicio';
	protected $primaryKey = 'idTipoServicio';
	public $timestamps = false;

	protected $fillable = [
		'descripcion'
	];
}
