<?php
namespace App\Models;
use App\Support\Mailer;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];
    protected $casts = ['paid_at' => 'datetime'];
    public function items() { return $this->hasMany(OrderItem::class); }
    public function user() { return $this->belongsTo(User::class); }

    public function markPaid(string $ref): void
    {
        if ($this->payment_status === 'Paid') return;
        $this->update(['payment_status' => 'Paid', 'payment_ref' => $ref, 'paid_at' => now()]);
        Mailer::send([$this->user->email, config('jetflo.email')], "Payment receipt – {$this->number}", $this->receiptText());
    }

    public function receiptText(): string
    {
        $l = "PAYMENT RECEIPT – " . config('jetflo.name') . "\nOrder: {$this->number}\nPaid on: " . optional($this->paid_at)->format('d M Y H:i') . "\nPayment ref: {$this->payment_ref}\nMethod: {$this->payment_method}\n\n";
        foreach ($this->items as $i) $l .= "{$i->name} x{$i->qty}  Rs " . number_format($i->price * $i->qty) . "\n";
        return $l . "\nTOTAL PAID: Rs " . number_format($this->total) . "\n\nView/print your receipt: " . route('account.orders.receipt', $this);
    }
}
