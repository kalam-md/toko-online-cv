<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'tax_percent' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    /**
     * Get the user that owns the order.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the order items for the order.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the formatted total price attribute
     */
    public function getFormattedTotalPriceAttribute()
    {
        return 'Rp ' . number_format($this->total_price, 0, ',', '.');
    }

    /**
     * Get the formatted tax amount attribute
     */
    public function getFormattedTaxAmountAttribute()
    {
        return 'Rp ' . number_format($this->tax_amount, 0, ',', '.');
    }

    /**
     * Get subtotal before tax
     */
    public function getSubtotalAttribute()
    {
        return $this->total_price - $this->tax_amount;
    }

    /**
     * Get formatted subtotal
     */
    public function getFormattedSubtotalAttribute()
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }

    /**
     * Get total quantity of items
     */
    public function getTotalQtyAttribute()
    {
        return $this->orderItems()->sum('qty');
    }

    /**
     * Generate WhatsApp message
     */
    public function generateWhatsAppMessage()
    {
        $message = "🛒 *PESANAN BARU*\n";
        $message .= "━━━━━━━━━━━━━━━━━━━\n\n";
        
        $message .= "📋 *Detail Pesanan:*\n";
        $message .= "• No. Order: {$this->order_no}\n";
        $message .= "• Nama: {$this->customer_name}\n";
        $message .= "• No. HP: {$this->customer_phone}\n";
        $message .= "• Alamat: {$this->customer_address}\n\n";
        
        $message .= "🛍️ *Daftar Produk:*\n";
        foreach ($this->orderItems as $item) {
            $subtotal = $item->price * $item->qty;
            $message .= "• {$item->product->name}\n";
            $message .= "  Qty: {$item->qty} x " . number_format($item->price, 0, ',', '.') . "\n";
            $message .= "  Subtotal: Rp " . number_format($subtotal, 0, ',', '.') . "\n\n";
        }
        
        $message .= "💰 *Ringkasan:*\n";
        $message .= "• Subtotal: {$this->formatted_subtotal}\n";
        $message .= "• PPN ({$this->tax_percent}%): {$this->formatted_tax_amount}\n";
        $message .= "• *Total: {$this->formatted_total_price}*\n\n";
        
        if ($this->notes) {
            $message .= "📝 *Catatan:*\n{$this->notes}\n\n";
        }
        
        $message .= "━━━━━━━━━━━━━━━━━━━\n";
        $message .= "Terima kasih atas pesanan Anda! 🙏";
        
        return $message;
    }

    /**
     * Get WhatsApp URL
     */
    public function getWhatsAppUrl()
    {
        $message = $this->generateWhatsAppMessage();
        $encodedMessage = urlencode($message);
        return "https://wa.me/{$this->send_to_number}?text={$encodedMessage}";
    }
}