<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'business_name',
        'subtitle',
        'whatsapp_number',
        'whatsapp_message',
        'address',
        'opening_hours',
        'instagram',
        'is_open',
        'primary_color',
        'secondary_color',
    ];

    protected $casts = [
        'is_open' => 'boolean',
    ];

    /**
     * Gera o link completo do WhatsApp
     */
    public function getWhatsappLinkAttribute(): string
    {
        if (empty($this->whatsapp_number)) {
            return '#';
        }

        $number = preg_replace('/[^0-9]/', '', $this->whatsapp_number);
        $message = $this->whatsapp_message ? urlencode($this->whatsapp_message) : '';
        
        return "https://wa.me/{$number}" . ($message ? "?text={$message}" : '');
    }
}
