<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['Straatnaam', 'Huisnummer', 'Postcode', 'Stad', 'IsActief', 'Opmerking'])]
class Contact extends Model
{
    protected $table = 'Contact';

    protected $primaryKey = 'Id';

    const CREATED_AT = 'DatumAangemaakt';

    const UPDATED_AT = 'DatumGewijzigd';

    protected function casts(): array
    {
        return [
            'IsActief' => 'boolean',
        ];
    }

    public function leveranciers(): HasMany
    {
        return $this->hasMany(Leverancier::class, 'ContactId');
    }
}
