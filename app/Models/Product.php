<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = ['name','description','price','stock','category','image_path','is_active'];
    protected function casts(): array {
        return ['price'=>'decimal:2','stock'=>'integer','is_active'=>'boolean'];
    }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function scopeActive($q) { return $q->where('is_active',true)->where('stock','>',0); }

    // Emoji helper for display
    public function getEmojiAttribute(): string {
        return match($this->category) {
            'electronics' => '💻','clothing' => '👕','books' => '📚',
            'food' => '☕','home' => '🏠', default => '📦',
        };
    }
}
