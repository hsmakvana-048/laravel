<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Test
 * 
 * @property int $id
 * @property string|null $name
 * @property int|null $price
 *
 * @package App\Models
 */
class Test extends Model
{
	protected $table = 'test';
	public $timestamps = false;

	protected $casts = [
		'price' => 'int'
	];

	protected $fillable = [
		'name',
		'price'
	];
}
