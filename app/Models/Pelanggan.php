<?php
namespace App\Models;
use app\Models\Pelanggan;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class);
    }
}
