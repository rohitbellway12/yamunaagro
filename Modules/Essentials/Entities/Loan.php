<?php

namespace Modules\Essentials\Entities;

use App\User;
use Illuminate\Database\Eloquent\Model;


class Loan extends Model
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
    protected $table = 'loans';

    /**
     * Get all the children of the knowledge base.
     */
    public function employee()
    {
        return $this->belongsTo(User::class);
    }
}
