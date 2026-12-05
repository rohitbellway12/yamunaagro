<?php

namespace Modules\Essentials\Entities;

use Illuminate\Database\Eloquent\Model;


class CustomBonus extends Model
{
    /**
	 * The attributes that aren't mass assignable.
	 *
	 * @var array
	 */

    protected $guarded = ['id'];

    /**
    * The table associated with the model.
    *
    * @var string
    */
    protected $table = 'custom_bonus';

    /**
     * Get all the children of the knowledge base.
     */

}
