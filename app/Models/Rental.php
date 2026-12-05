<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Rental extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'rentals';

    /**
     * The primary key associated with the table.
     *
     * @var string
     */
    protected $primaryKey = 'idRental';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'customer_id',
        'tanggalMulai',
        'tanggalSelesai',
        'totalBiaya',
        'statusPenyewaan',
        'keputusanPengajuan',
        'alasanPenolakan',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggalMulai' => 'date',
            'tanggalSelesai' => 'date',
            'totalBiaya' => 'decimal:2',
        ];
    }

    /**
     * Get the customer that owns the rental.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'idCustomer');
    }

    /**
     * Get the rental details.
     */
    public function rentalDetails(): HasMany
    {
        return $this->hasMany(RentalDetail::class, 'rental_id', 'idRental');
    }

    /**
     * Alias for rentalDetails.
     */
    public function details(): HasMany
    {
        return $this->rentalDetails();
    }

    /**
     * Get the equipments in this rental.
     */
    public function equipments(): BelongsToMany
    {
        return $this->belongsToMany(
            Equipment::class,
            'rental_details',
            'rental_id',
            'equipment_id',
            'idRental',
            'idEquipment'
        )->withPivot(['jumlah', 'hargaSewaSatuan', 'subtotal'])->withTimestamps();
    }

    /**
     * Get the payments for the rental.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'rental_id', 'idRental');
    }

    /**
     * Get the return record for the rental.
     */
    public function returnRecord(): HasOne
    {
        return $this->hasOne(ReturnRecord::class, 'rental_id', 'idRental');
    }

    /**
     * Status helper methods.
     */
    public function isMenunggu(): bool
    {
        return $this->keputusanPengajuan === 'Menunggu';
    }

    public function isDisetujui(): bool
    {
        return $this->keputusanPengajuan === 'Disetujui';
    }

    public function isDitolak(): bool
    {
        return $this->keputusanPengajuan === 'Ditolak';
    }

    public function isDipesan(): bool
    {
        return $this->statusPenyewaan === 'Dipesan';
    }

    public function isDisewa(): bool
    {
        return $this->statusPenyewaan === 'Disewa';
    }

    public function isDikembalikan(): bool
    {
        return $this->statusPenyewaan === 'Dikembalikan';
    }

    public function isSelesai(): bool
    {
        return $this->statusPenyewaan === 'Selesai';
    }

    /**
     * Calculate total fines associated with this rental via its return record.
     */
    public function getTotalFines(): float
    {
        if (! $this->returnRecord) {
            return 0.0;
        }

        return (float) $this->returnRecord->fines()->sum('jumlahDenda');
    }

    /**
     * Check if payment is fully paid and verified.
     */
    public function isPaymentLunas(): bool
    {
        if ($this->payments()->count() === 0) {
            return false;
        }

        $totalPaid = (float) $this->payments()
            ->where('statusPembayaran', 'Lunas')
            ->where('terverifikasi', true)
            ->sum('jumlahDibayar');

        return $totalPaid >= (float) $this->totalBiaya;
    }

    /**
     * Check if the rental transaction can be transitioned to 'Selesai'.
     * Condition: Equipment has been returned ('Dikembalikan') and payment is 'Lunas'.
     */
    public function canBeCompleted(): bool
    {
        return $this->statusPenyewaan === 'Dikembalikan' && $this->isPaymentLunas();
    }
}

