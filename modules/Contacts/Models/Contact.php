<?php

namespace Modules\Contacts\Models;

use App\Models\Appointment;
use App\Models\Company;
use App\Models\User;
use App\Scopes\CompanyScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Modules\Wpbox\Models\Message;
use Modules\Wpbox\Traits\Whatsapp;

class Contact extends Model
{
    use SoftDeletes;
    use Whatsapp;

    protected $table = 'contacts';
    public $guarded = [];

    protected $casts = [
        'borrado' => 'integer',
    ];

    public function scopeActivos($query)
    {
        return $query->where('contacts.borrado', 0);
    }

    public function scopeInactivos($query)
    {
        return $query->where('contacts.borrado', 1);
    }

    public function messages()
    {
        return $this->hasMany(Message::class)->orderBy('created_at', 'DESC');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'contact_id', 'id')
            ->orderBy('fecha', 'DESC')
            ->orderBy('hora', 'DESC');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function groups()
    {
        return $this->belongsToMany(
            Group::class,
            'groups_contacts',
            'contact_id',
            'group_id'
        );
    }

    public function getCompany()
    {
        return Company::findOrFail($this->company_id);
    }

    public function fields()
    {
        return $this->belongsToMany(
            Field::class,
            'custom_contacts_fields_contacts',
            'contact_id',
            'custom_contacts_field_id'
        )->withPivot('value');
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * Devuelve el conteo de historial protegido que impide el borrado físico.
     */
    public function getProtectedHistoryCounts(): array
    {
        $messages = (int) DB::table('messages')
            ->where('contact_id', $this->id)
            ->count();

        $citas = (int) DB::table('citas')
            ->where('contact_id', $this->id)
            ->count();

        $campaigns = (int) DB::table('wa_campaings')
            ->where('contact_id', $this->id)
            ->count();

        return [
            'messages' => $messages,
            'citas' => $citas,
            'campaigns' => $campaigns,
            'total' => $messages + $citas + $campaigns,
        ];
    }

    private function trimString($str, $maxLength)
    {
        if (mb_strlen($str) <= $maxLength) {
            return $str;
        } else {
            $trimmed = mb_substr($str, 0, $maxLength);
            $lastSpaceIndex = mb_strrpos($trimmed, ' ');

            if ($lastSpaceIndex !== false) {
                return mb_substr($trimmed, 0, $lastSpaceIndex).'...';
            } else {
                return $trimmed.'...';
            }
        }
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

        static::created(function ($model) {
            $country_id = $model->getCountryByPhoneNumber($model->phone);
            if ($country_id) {
                $model->country_id = $country_id;
                $model->update();
            }
        });
    }

    private function getCountryByPhoneNumber($phoneNumber)
    {
        if (strpos($phoneNumber, '+') !== 0) {
            $phoneNumber = '+'.$phoneNumber;
        }

        $prefixes = Country::pluck('id', 'phone_code');

        if (preg_match('/^\+(\d{1})/', $phoneNumber, $matches)) {
            $prefix = $matches[1];

            if (isset($prefixes[$prefix])) {
                return $prefixes[$prefix];
            } elseif (preg_match('/^\+(\d{2})/', $phoneNumber, $matches)) {
                $prefix = $matches[1];

                if (isset($prefixes[$prefix])) {
                    return $prefixes[$prefix];
                } elseif (preg_match('/^\+(\d{3})/', $phoneNumber, $matches)) {
                    $prefix = $matches[1];

                    if (isset($prefixes[$prefix])) {
                        return $prefixes[$prefix];
                    }
                }
            }
        }

        return null;
    }
}