<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    const STATUS_EN_ATTENTE = 'en_attente';
    const STATUS_VALIDEE = 'validee';
    const STATUS_EXPEDIEE = 'expediee';
    const STATUS_LIVREE = 'livree';
    const STATUS_ANNULEE = 'annulee';

    const PAYMENT_STATUS_PENDING = 'pending';
    const PAYMENT_STATUS_PAID = 'paid';
    const PAYMENT_STATUS_FAILED = 'failed';

    public static function statuses(): array
    {
        return [
            self::STATUS_EN_ATTENTE,
            self::STATUS_VALIDEE,
            self::STATUS_EXPEDIEE,
            self::STATUS_LIVREE,
            self::STATUS_ANNULEE,
        ];
    }
    /**
     * Colonnes modifiables en masse.
     */
    protected $fillable = [
        'user_id',
        'total_amount',
        'status',
        'shipping_address',
        'billing_address',
        'payment_method',
        'payment_status',
        'payment_reference',
    ];

    /**
     * Une commande appartient à un utilisateur.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Une commande contient plusieurs lignes de commande.
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}

