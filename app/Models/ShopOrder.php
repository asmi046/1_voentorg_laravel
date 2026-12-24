<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Orchid\Filters\Filterable;
use Orchid\Filters\Types\Like;
use Orchid\Filters\Types\Where;
use Orchid\Screen\AsSource;

class ShopOrder extends Model
{
    use AsSource;
    use Filterable;

    protected $table = 'shop_orders';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'comment',
        'promo_code',
        'cart_summ',
        'discount_summ',
        'total_summ',
        'payment_id',
        'payment_status',
        'payment_status_text',
        'session_id',
        'user_id',
        'agree_personal_data',
        'agree_policy',
        'agree_mailing',
    ];

    protected $casts = [
        'cart_summ' => 'decimal:2',
        'discount_summ' => 'decimal:2',
        'total_summ' => 'decimal:2',
        'agree_personal_data' => 'boolean',
        'agree_policy' => 'boolean',
        'agree_mailing' => 'boolean',
    ];

    protected $allowedSorts = [
        'id',
        'created_at',
        'name',
        'phone',
        'total_summ',
        'payment_status',
    ];

    protected $allowedFilters = [
        'id' => Where::class,
        'name' => Like::class,
        'email' => Like::class,
        'phone' => Like::class,
        'promo_code' => Like::class,
        'payment_status' => Where::class,
        'session_id' => Where::class,
        'user_id' => Where::class,
    ];

    public function delivery(): HasOne
    {
        return $this->hasOne(ShopOrderDelivery::class, 'order_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ShopOrderItem::class, 'order_id');
    }
}
