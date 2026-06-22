<?php

namespace App\Services;

class InvoiceCalculator
{
    /**
     * Calculate per-line and invoice totals from raw line data.
     *
     * Rounding contract: every computed money value is rounded to 2 decimal
     * places with round($x, 2) AS IT IS PRODUCED. Invoice totals are the sums
     * of the already-rounded per-line values. This ensures server-side results
     * always match any client-side preview that mirrors the same rounding order.
     *
     * @param  array<int, array{quantity: float, unit_price: float, discount_percent?: float, tax_percent?: float}>  $lines
     * @return array{lines: list<array>, subtotal: float, discount_total: float, tax_total: float, grand_total: float}
     */
    public function calculate(array $lines): array
    {
        $computed       = [];
        $subtotal       = 0.0;
        $discountTotal  = 0.0;
        $taxTotal       = 0.0;
        $grandTotal     = 0.0;

        foreach ($lines as $line) {
            $quantity        = (float) ($line['quantity'] ?? 0);
            $unitPrice       = (float) ($line['unit_price'] ?? 0);
            $discountPercent = (float) ($line['discount_percent'] ?? 0);
            $taxPercent      = (float) ($line['tax_percent'] ?? 0);

            $lineSubtotal    = round($quantity * $unitPrice, 2);
            $lineDiscountAmt = round($lineSubtotal * ($discountPercent / 100), 2);
            $taxable         = round($lineSubtotal - $lineDiscountAmt, 2);
            $lineTaxAmt      = round($taxable * ($taxPercent / 100), 2);
            $lineTotal       = round($taxable + $lineTaxAmt, 2);

            $computed[] = [
                'line_subtotal'    => $lineSubtotal,
                'line_discount_amt' => $lineDiscountAmt,
                'taxable'          => $taxable,
                'line_tax_amt'     => $lineTaxAmt,
                'line_total'       => $lineTotal,
            ];

            $subtotal      += $lineSubtotal;
            $discountTotal += $lineDiscountAmt;
            $taxTotal      += $lineTaxAmt;
            $grandTotal    += $lineTotal;
        }

        return [
            'lines'          => $computed,
            'subtotal'       => round($subtotal, 2),
            'discount_total' => round($discountTotal, 2),
            'tax_total'      => round($taxTotal, 2),
            'grand_total'    => round($grandTotal, 2),
        ];
    }
}
