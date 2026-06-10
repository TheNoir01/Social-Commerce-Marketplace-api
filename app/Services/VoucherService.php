<?php

namespace App\Services;

use App\Models\Voucher;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class VoucherService
{
    public function resolve(?string $voucherCode, float $subtotal): array
    {
        if (! $voucherCode) {
            return [null, 0.0];
        }

        $voucher = Voucher::whereRaw('UPPER(code) = ?', [strtoupper(trim($voucherCode))])->first();

        if (! $voucher) {
            throw ValidationException::withMessages([
                'voucher_code' => 'Voucher tidak ditemukan.',
            ]);
        }

        if (! $voucher->is_active) {
            throw ValidationException::withMessages([
                'voucher_code' => 'Voucher tidak aktif.',
            ]);
        }

        if ($voucher->starts_at && Carbon::now()->lt($voucher->starts_at)) {
            throw ValidationException::withMessages([
                'voucher_code' => 'Voucher belum berlaku.',
            ]);
        }

        if ($voucher->ends_at && Carbon::now()->gt($voucher->ends_at)) {
            throw ValidationException::withMessages([
                'voucher_code' => 'Voucher sudah kedaluwarsa.',
            ]);
        }

        if ($voucher->usage_limit !== null && $voucher->used_count >= $voucher->usage_limit) {
            throw ValidationException::withMessages([
                'voucher_code' => 'Voucher sudah habis digunakan.',
            ]);
        }

        if ($subtotal < (float) $voucher->min_order_amount) {
            throw ValidationException::withMessages([
                'voucher_code' => 'Minimum belanja voucher belum tercapai.',
            ]);
        }

        $discount = $voucher->type === 'percent'
            ? ($subtotal * ((float) $voucher->value / 100))
            : (float) $voucher->value;

        if ($voucher->max_discount_amount !== null) {
            $discount = min($discount, (float) $voucher->max_discount_amount);
        }

        $discount = min($discount, $subtotal);

        return [$voucher, round($discount, 2)];
    }
}
