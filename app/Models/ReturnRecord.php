<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReturnRecord extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'return_records';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'idReturn';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'rental_id',
        'tanggalKembaliAktual',
        'kondisiAlat',
        'keteranganKondisi',
        'terlambat',
        'selisihHariTerlambat',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggalKembaliAktual' => 'date',
            'terlambat' => 'boolean',
            'selisihHariTerlambat' => 'integer',
        ];
    }

    /**
     * Get the rental associated with this return record.
     */
    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class, 'rental_id', 'idRental');
    }

    /**
     * Get the fines associated with this return record.
     */
    public function fines(): HasMany
    {
        return $this->hasMany(Fine::class, 'return_record_id', 'idReturn');
    }
}

