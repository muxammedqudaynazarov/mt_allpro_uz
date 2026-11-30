<?php

namespace App\Models;

use App\Support\PersonName;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Guruh talabasi. Talabalar tizimga kirmaydi — ular Zoom'dagi ismi (va Zoom'ga
 * kirgan bo'lsa, Zoom ID/email) bo'yicha avtomatik aniqlanadi. Administrator
 * bir talabaning turli yozuvlarini birlashtirishi mumkin, tizim buni eslab qoladi.
 */
class Student extends Model
{
    use HasFactory;

    protected $fillable = ['group_id', 'name', 'is_ignored', 'hemis_id', 'picture_url', 'hemis_synced_id', 'hemis_synced_at', 'hemis_error'];

    protected function casts(): array
    {
        return ['is_ignored' => 'boolean', 'hemis_synced_at' => 'datetime'];
    }

    /** HEMIS holati: synced — ma'lumot olingan, pending — ID kiritilgan/o'zgargan, not_found — HEMIS'da yo'q. */
    /** Ekranda, Excel'da va jurnalda ko'rinadigan nom — katta harflarda. */
    public function displayName(): string
    {
        return (string) PersonName::upper($this->name);
    }

    /**
     * Qisqa ism: "AMINBAYEVA D.X." — HEMIS'dan olingan to'liq F.I.Sh. uchun (familiya, ism,
     * otasining ismi). Zoom'dan kelgan ism ("4A Ali", "Samsung A52") o'zgarishsiz qoladi.
     */
    public function shortName(): string
    {
        $parts = preg_split('/\s+/u', trim((string) $this->name)) ?: [];
        if (! $this->hemis_synced_id || count($parts) < 2) {
            return $this->displayName();
        }

        return PersonName::short($parts[0], $parts[1], $parts[2] ?? null);
    }

    public function hemisStatus(): ?string
    {
        if (! $this->hemis_id) {
            return null;
        }
        if ($this->hemis_synced_id !== $this->hemis_id) {
            return 'pending';
        }

        return $this->hemis_error ? 'not_found' : 'synced';
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class)->withTrashed();
    }

    public function aliases(): HasMany
    {
        return $this->hasMany(StudentAlias::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(LessonAttendance::class);
    }

    public function participations(): HasMany
    {
        return $this->hasMany(ZoomParticipation::class);
    }

    public function scopeCounted(Builder $query): Builder
    {
        return $query->where('is_ignored', false);
    }
}
