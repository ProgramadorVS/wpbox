<?php

namespace App\Models;

use App\Models\Company as Company;
use App\Scopes\CompanyScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Contacts\Models\Contact;
use Modules\Wpbox\Models\Message;

class Appointment extends Model
{
    use HasFactory;

    protected $table = 'citas';
    protected $guarded = [];

    public function contact()
    {
        return $this->belongsTo(Contact::class)->withTrashed();
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'cita_id', 'id');
    }

    /**
     * Relación con la compañía
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Relación con el doctor
     */
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    protected static function booted()
    {
        static::addGlobalScope(new CompanyScope);

        static::creating(function ($model) {
            $company_id = session('company_id', null);
            if ($company_id) {
                $model->company_id = $company_id;
            }
        });
    }
}