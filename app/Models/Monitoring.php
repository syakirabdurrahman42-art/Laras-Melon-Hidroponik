<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Monitoring extends Model
{
    protected $table = 'monitoring';

    protected $fillable = ['budidaya_id', 'user_id', 'waktu_ukur', 'ph', 'ppm', 'status', 'catatan'];

    protected function casts(): array
    {
        return [
            'waktu_ukur' => 'datetime',
            'ph' => 'decimal:2',
        ];
    }

    public function budidaya()
    {
        return $this->belongsTo(Budidaya::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
