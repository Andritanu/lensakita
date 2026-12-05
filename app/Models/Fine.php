<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fine extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'fines';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'idFine';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'return_record_id',
        'jenisDenda',
        'jumlahDenda',
        'alasan',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jumlahDenda' => 'decimal:2',
        ];
    }

    /**
     * Get the return record associated with this fine.
     */
    public function returnRecord(): BelongsTo
    {
        return $this->belongsTo(ReturnRecord::class, 'return_record_id', 'idReturn');
    }
}

