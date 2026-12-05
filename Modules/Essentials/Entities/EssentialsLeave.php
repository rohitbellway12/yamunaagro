<?php

namespace Modules\Essentials\Entities;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions; // Import the LogOptions class
use Spatie\Activitylog\Traits\LogsActivity;

class EssentialsLeave extends Model
{
    use LogsActivity;

    protected static $logAttributes = ['*'];
    protected static $logAttributesToIgnore = ['created_at', 'updated_at'];
    protected static $logOnlyDirty = true;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    /**
     * Relation to the user who requested the leave.
     */
    public function user()
    {
        return $this->belongsTo(\App\User::class);
    }

    /**
     * Relation to the type of leave.
     */
    public function leave_type()
    {
        return $this->belongsTo(\Modules\Essentials\Entities\EssentialsLeaveType::class, 'essentials_leave_type_id');
    }

    /**
     * Relation to the user who changed the leave request.
     */
    public function changed_by_user()
    {
        return $this->belongsTo(\App\User::class, 'changed_by');
    }

    /**
     * This method is required for the Spatie Activitylog package.
     * It defines what and how the model should log.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll() // Log all attributes (you can specify fields here instead)
            ->logOnlyDirty() // Log only changed attributes
            ->dontLogIfAttributesChangedOnly(['created_at', 'updated_at']); // Ignore specific attributes
    }
}
