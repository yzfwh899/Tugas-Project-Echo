<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assets extends Model
{
    protected static function booted()
    {
        static::creating(function ($asset) {
            if (empty($asset->code)) {
                $month = now()->format('m');
                $year = now()->format('Y');

                $lastCode = self::whereYear('created_at', $year)
                    ->whereMonth('created_at', $month)
                    ->orderByDesc('id')
                    ->value('code');

                if ($lastCode) {
                    $lastNumber = (int) explode('/', $lastCode)[1];
                    $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
                } else {
                    $newNumber = '0001';
                }

                $asset->code = "INV/{$newNumber}/{$month}/{$year}";
            }
        });
    }
}
