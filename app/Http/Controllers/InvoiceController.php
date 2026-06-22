<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInvoiceRequest;
use App\Models\Customer;
use App\Models\Invoice;
use App\Services\InvoiceCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Mpdf\Mpdf;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('customer')->latest()->get();
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $customers          = Customer::orderBy('name')->get();
        $selectedCustomerId = session('new_customer_id');
        return view('invoices.create', compact('customers', 'selectedCustomerId'));
    }

    public function store(StoreInvoiceRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // Recompute everything server-side — client totals are never read from the request.
        $lines = array_map(fn($item) => [
            'quantity'         => $item['quantity'],
            'unit_price'       => $item['unit_price'],
            'discount_percent' => $item['discount_percent'] ?? 0,
            'tax_percent'      => $item['tax_percent'] ?? 0,
        ], $validated['items']);

        $calc = (new InvoiceCalculator)->calculate($lines);

        $invoice = DB::transaction(function () use ($validated, $calc) {
            $year   = (int) date('Y', strtotime($validated['issue_date']));
            $number = $this->generateNumber($validated['document_type'], $year);

            $invoice = Invoice::create([
                'customer_id'    => $validated['customer_id'],
                'document_type'  => $validated['document_type'],
                'number'         => $number,
                'issue_date'     => $validated['issue_date'],
                'subtotal'       => $calc['subtotal'],
                'discount_total' => $calc['discount_total'],
                'tax_total'      => $calc['tax_total'],
                'grand_total'    => $calc['grand_total'],
                'notes'          => $validated['notes'] ?? null,
            ]);

            foreach (array_values($validated['items']) as $i => $item) {
                $line = $calc['lines'][$i];
                $invoice->items()->create([
                    'description'      => $item['description'],
                    'quantity'         => $item['quantity'],
                    'unit_price'       => $item['unit_price'],
                    'discount_percent' => $item['discount_percent'] ?? 0,
                    'tax_percent'      => $item['tax_percent'] ?? 0,
                    'line_total'       => $line['line_total'],
                ]);
            }

            return $invoice;
        });

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'تم حفظ الفاتورة بنجاح');
    }

    public function show(string $id)
    {
        $invoice = Invoice::with('customer', 'items')->findOrFail($id);
        return view('invoices.show', compact('invoice'));
    }

    public function pdf(Invoice $invoice): Response
    {
        $invoice->load('customer', 'items');

        $tmpDir = storage_path('app/mpdf-tmp');
        if (!is_dir($tmpDir)) {
            mkdir($tmpDir, 0755, true);
        }

        $html = view('invoices.pdf', compact('invoice'))->render();

        $mpdf = new Mpdf([
            'mode'             => 'utf-8',
            'dir'              => 'rtl',
            'default_font'     => 'xbriyaz',
            'tempDir'          => $tmpDir,
            'autoScriptToLang' => true,
            'autoLangToFont'   => true,
        ]);

        $mpdf->WriteHTML($html);

        $pdf = $mpdf->Output($invoice->number . '.pdf', 'S');

        return response($pdf, 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $invoice->number . '.pdf"',
        ]);
    }

    /**
     * Generate a unique sequential number inside an open transaction.
     * Format: {PREFIX}-{YEAR}-{NNNN}  e.g. INV-2026-0001
     * lockForUpdate() prevents duplicate sequences under concurrent inserts.
     */
    private function generateNumber(string $type, int $year): string
    {
        $prefix  = $type === 'invoice' ? 'INV' : 'QUO';
        $pattern = $prefix . '-' . $year . '-%';

        $latest = Invoice::where('number', 'like', $pattern)
            ->lockForUpdate()
            ->orderByDesc('id')
            ->value('number');

        $seq = $latest ? ((int) substr(strrchr($latest, '-'), 1)) + 1 : 1;

        return sprintf('%s-%d-%04d', $prefix, $year, $seq);
    }
}
