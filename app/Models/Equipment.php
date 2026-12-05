<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipment extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'equipments';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'idEquipment';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'nama',
        'deskripsi',
        'gambar',
        'hargaSewa',
        'stok',
        'tampilDiKatalog',
    ];

    /**
     * Get the full URL to the equipment image.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        if (str_starts_with($this->gambar, 'http://') || str_starts_with($this->gambar, 'https://')) {
            return $this->gambar;
        }

        return asset('storage/' . $this->gambar);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'hargaSewa' => 'decimal:2',
            'stok' => 'integer',
            'tampilDiKatalog' => 'boolean',
        ];
    }

    /**
     * Get the category that owns the equipment.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id', 'idCategory');
    }

    /**
     * Get the rental details referencing this equipment.
     */
    public function rentalDetails(): HasMany
    {
        return $this->hasMany(RentalDetail::class, 'equipment_id', 'idEquipment');
    }

    /**
     * Get the rentals that include this equipment.
     */
    public function rentals(): BelongsToMany
    {
        return $this->belongsToMany(
            Rental::class,
            'rental_details',
            'equipment_id',
            'rental_id',
            'idEquipment',
            'idRental'
        )->withPivot(['jumlah', 'hargaSewaSatuan', 'subtotal'])->withTimestamps();
    }

    /**
     * Calculate booked/occupied stock within a specific date range.
     * Only rentals with status 'Dipesan' or 'Disewa' and not 'Ditolak' occupy stock.
     */
    public function getBookedStock(string $startDate, string $endDate): int
    {
        return (int) $this->rentalDetails()
            ->whereHas('rental', function ($query) use ($startDate, $endDate) {
                $query->whereIn('statusPenyewaan', ['Dipesan', 'Disewa'])
                    ->where('keputusanPengajuan', '!=', 'Ditolak')
                    ->where('tanggalMulai', '<=', $endDate)
                    ->where('tanggalSelesai', '>=', $startDate);
            })
            ->sum('jumlah');
    }

    /**
     * Calculate remaining available stock for a specific date range.
     */
    public function getAvailableStock(string $startDate, string $endDate): int
    {
        $booked = $this->getBookedStock($startDate, $endDate);
        return max(0, $this->stok - $booked);
    }
}

