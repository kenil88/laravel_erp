<?php

namespace Tests\Unit;

use App\Services\InvoiceCalculator;
use PHPUnit\Framework\TestCase;

class InvoiceCalculatorTest extends TestCase
{
    private InvoiceCalculator $calc;

    protected function setUp(): void
    {
        $this->calc = new InvoiceCalculator();
    }

    public function test_two_line_invoice_totals(): void
    {
        $result = $this->calc->calculate([
            ['quantity' => 2, 'unit_price' => 100.00, 'discount_percent' => 10, 'tax_percent' => 5],
            ['quantity' => 3, 'unit_price' => 50.00,  'discount_percent' => 0,  'tax_percent' => 15],
        ]);

        // Line 1
        $this->assertSame(200.00, $result['lines'][0]['line_subtotal']);
        $this->assertSame(20.00,  $result['lines'][0]['line_discount_amt']);
        $this->assertSame(180.00, $result['lines'][0]['taxable']);
        $this->assertSame(9.00,   $result['lines'][0]['line_tax_amt']);
        $this->assertSame(189.00, $result['lines'][0]['line_total']);

        // Line 2
        $this->assertSame(150.00, $result['lines'][1]['line_subtotal']);
        $this->assertSame(0.00,   $result['lines'][1]['line_discount_amt']);
        $this->assertSame(150.00, $result['lines'][1]['taxable']);
        $this->assertSame(22.50,  $result['lines'][1]['line_tax_amt']);
        $this->assertSame(172.50, $result['lines'][1]['line_total']);

        // Invoice totals
        $this->assertSame(350.00, $result['subtotal']);
        $this->assertSame(20.00,  $result['discount_total']);
        $this->assertSame(31.50,  $result['tax_total']);
        $this->assertSame(361.50, $result['grand_total']);
    }

    public function test_rounding_sensitive_discount(): void
    {
        $result = $this->calc->calculate([
            ['quantity' => 1, 'unit_price' => 10.00, 'discount_percent' => 3.33, 'tax_percent' => 0],
        ]);

        $this->assertSame(10.00, $result['lines'][0]['line_subtotal']);
        $this->assertSame(0.33,  $result['lines'][0]['line_discount_amt']);
        $this->assertSame(9.67,  $result['lines'][0]['taxable']);
        $this->assertSame(0.00,  $result['lines'][0]['line_tax_amt']);
        $this->assertSame(9.67,  $result['lines'][0]['line_total']);

        $this->assertSame(9.67,  $result['grand_total']);
    }
}
