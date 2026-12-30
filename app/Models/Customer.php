<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_code', 'name', 'email', 'phone', 'address', 'type', 'status', 'created_by',
    ];

    public static function createWithGeneratedCode(array $attributes): static
    {
        return DB::transaction(function () use ($attributes): static {
            $customer = static::query()->create([
                ...$attributes,
                'customer_code' => 'PENDING-'.Str::uuid(),
            ]);

            $sequence = (int) $customer->getKey();
            $customerCode = 'CUS'.str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);

            while (static::query()->where('customer_code', $customerCode)->exists()) {
                $sequence++;
                $customerCode = 'CUS'.str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);
            }

            $customer->forceFill(['customer_code' => $customerCode])->save();

            return $customer;
        });
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }
}