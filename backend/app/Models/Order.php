<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUSES = [
        'new' => 'New',
        'confirmed' => 'Confirmed',
        'shipping' => 'Out for Delivery',
        'delivered' => 'Delivered',
        'canceled' => 'Canceled',
    ];

    private const STATUS_ALIASES = [
        'new' => ['new', 'جديد', 'جديدة', 'طلب جديد'],
        'confirmed' => ['confirmed', 'تم التأكيد', 'تم تاكيد', 'تم تأكيد الطلب', 'مؤكد', 'مؤكدة'],
        'shipping' => ['shipping', 'shipped', 'out for delivery', 'in transit', 'في الطريق', 'خرج للتوصيل', 'في التوصيل', 'قيد التوصيل', 'تم الشحن'],
        'delivered' => ['delivered', 'تم التوصيل', 'تم التسليم', 'مكتمل', 'وصل'],
        'canceled' => ['canceled', 'cancelled', 'ملغي', 'ملغى', 'ملغية', 'ملغاة', 'تم الإلغاء', 'تم الالغاء'],
    ];

    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'city_address',
        'quantities',
        'quantity',
        'total',
        'status',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'quantities' => 'array',
        ];
    }

    public static function normalizeStatus(?string $status): string
    {
        $status = strtolower(trim($status ?? ''));

        foreach (self::STATUS_ALIASES as $canonical => $aliases) {
            if (in_array($status, $aliases, true)) {
                return $canonical;
            }
        }

        return $status;
    }

    public static function statusInputValues(): array
    {
        return array_merge(...array_values(self::STATUS_ALIASES));
    }

    public static function statusAliases(string $status): array
    {
        return self::STATUS_ALIASES[$status] ?? [];
    }

    public function getStatusAttribute(?string $value): string
    {
        return self::normalizeStatus($value);
    }

    public function setStatusAttribute(?string $value): void
    {
        $this->attributes['status'] = self::normalizeStatus($value);
    }

    public function getWhatsappNumberAttribute(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone) ?? '';
        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '212')) {
            return preg_match('/^212[67]\d{8}$/', $digits) ? $digits : null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        return preg_match('/^[67]\d{8}$/', $digits) ? '212'.$digits : null;
    }

    public function scopeWithStatus(Builder $query, string $status): Builder
    {
        $aliases = array_map('strtolower', self::statusAliases($status));
        $placeholders = implode(', ', array_fill(0, count($aliases), '?'));

        return $query->whereRaw("LOWER(TRIM(status)) IN ({$placeholders})", $aliases);
    }
}
