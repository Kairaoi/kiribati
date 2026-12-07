<?php

namespace App\Models\National\Eregistry;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use OwenIt\Auditing\Contracts\Auditable;


class Division extends Model implements Auditable
{ 
    use HasFactory;
    use HasUuids;
    use \OwenIt\Auditing\Auditable;

    protected $table = 'divisions';

    protected $fillable = [
        'organisation_id',
        'name',
        'location',
        'is_active',
        'hod_id',
        'email',
        'phone',
        'created_by',
        'updated_by',
    ];

    protected $auditInclude = [
        'organisation_id',
        'name',
        'location',
        'is_active',
        'hod_id',
        'email',
        'phone',
        'created_by',
        'updated_by',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function organisation()
    {
        return $this->belongsTo(Organisation::class, 'organisation_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function hod()
    {
        return $this->belongsTo(User::class, 'hod_id');
    }
}
