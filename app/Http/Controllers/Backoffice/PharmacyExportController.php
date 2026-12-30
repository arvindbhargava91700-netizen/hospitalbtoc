<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\MedicinePurchase;
use App\Models\PharmacyBill;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PharmacyExportController extends Controller
{
    public function export(Request $request, string $type, string $format): Response|StreamedResponse
    {
        $validTypes = ['medicines', 'purchases', 'bills'];
        $validFormats = ['copy', 'csv', 'excel', 'pdf', 'print'];

        abort_unless(in_array($type, $validTypes, true), 404);
        abort_unless(in_array($format, $validFormats, true), 404);

        $search = trim((string) $request->query('search', ''));
        [$title, $filename, $headers, $rows] = $this->getDataset($type, $search);

        return match ($format) {
            'copy' => $this->toTsv($headers, $rows),
            'csv' => $this->toCsv($filename, $headers, $rows),
            'excel' => $this->toExcel($filename, $title, $headers, $rows),
            'pdf' => $this->toPdf($filename, $title, $headers, $rows),
            'print' => $this->toPrint($title, $headers, $rows),
        };
    }

    private function getDataset(string $type, string $search): array
    {
        if ($type === 'medicines') {
            $items = Medicine::with('category')
                ->when($search !== '', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('company', 'like', "%{$search}%")
                        ->orWhere('composition', 'like', "%{$search}%")
                        ->orWhere('group', 'like', "%{$search}%")
                        ->orWhere('unit', 'like', "%{$search}%")
                        ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
                })
                ->latest()
                ->get();

            $headers = [
                '#',
                'Medicine Name',
                'Medicine Company',
                'Medicine Composition',
                'Medicine Category',
                'Medicine Group',
                'Unit',
                'Unit/Packing',
                'Tax (%)',
                'Available Qty',
            ];

            $rows = $items->values()->map(fn (Medicine $m, int $i) => [
                $i + 1,
                $m->name,
                $m->company,
                $m->composition,
                $m->category?->name ?? '—',
                $m->group,
                $m->unit,
                $m->unit_packing,
                number_format((float) ($m->tax ?? 0), 2),
                $m->available_qty,
            ])->all();

            return ['Medicines Stock', 'medicines-stock-' . now()->format('Y-m-d'), $headers, $rows];
        }

        if ($type === 'purchases') {
            $items = MedicinePurchase::with('supplier')
                ->when($search !== '', function ($q) use ($search) {
                    $q->where('purchase_no', 'like', "%{$search}%")
                        ->orWhere('bill_no', 'like', "%{$search}%")
                        ->orWhereHas('supplier', fn ($sq) => $sq->where('supplier_name', 'like', "%{$search}%"));
                })
                ->latest('id')
                ->get();

            $headers = [
                'Pharmacy Purchase No',
                'Purchase Date',
                'Bill No',
                'Supplier Name',
                'Total (Rs.)',
                'Tax (Rs.)',
                'Discount (Rs.)',
                'Net Amount (Rs.)',
                'Payment Mode',
            ];

            $rows = $items->map(fn (MedicinePurchase $p) => [
                $p->purchase_no,
                $p->purchase_date?->format('d/m/Y h:i A') ?? '—',
                $p->bill_no ?: '—',
                $p->supplier?->supplier_name ?? '—',
                number_format((float) $p->total_amount, 2),
                number_format((float) $p->tax_amount, 2),
                number_format((float) $p->discount_amount, 2),
                number_format((float) $p->net_amount, 2),
                $p->payment_mode,
            ])->all();

            return ['Medicine Purchase List', 'medicine-purchases-' . now()->format('Y-m-d'), $headers, $rows];
        }

        $bills = PharmacyBill::query()
            ->when($search !== '', function ($q) use ($search) {
                $q->where('bill_no', 'like', "%{$search}%")
                    ->orWhere('case_id', 'like', "%{$search}%")
                    ->orWhere('patient_name', 'like', "%{$search}%")
                    ->orWhere('doctor_name', 'like', "%{$search}%");
            })
            ->latest('id')
            ->get();

        $headers = [
            'Bill No',
            'Case ID',
            'Date',
            'Patient Name',
            'Doctor Name',
            'Discount (Rs.)',
            'Amount (Rs.)',
            'Paid Amount (Rs.)',
            'Balance Amount (Rs.)',
        ];

        $rows = $bills->map(fn (PharmacyBill $b) => [
            $b->bill_no,
            $b->case_id ?: '—',
            $b->bill_date?->format('d/m/Y h:i A') ?? '—',
            $b->patient_name,
            $b->doctor_name ?: '—',
            number_format((float) $b->discount_amount, 2),
            number_format((float) $b->net_amount, 2),
            number_format((float) $b->paid_amount, 2),
            number_format((float) $b->balance_amount, 2),
        ])->all();

        return ['Pharmacy Bill', 'pharmacy-bills-' . now()->format('Y-m-d'), $headers, $rows];
    }

    private function toTsv(array $headers, array $rows): Response
    {
        $lines = [implode("\t", $headers)];
        foreach ($rows as $row) {
            $lines[] = implode("\t", array_map(fn ($v) => str_replace(["\t", "\r", "\n"], ' ', (string) $v), $row));
        }

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    private function toCsv(string $filename, array $headers, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for proper Excel encoding
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function toExcel(string $filename, string $title, array $headers, array $rows): Response
    {
        $html = View::make('backoffice.pharmacy.export-pdf', [
            'title' => $title,
            'headers' => $headers,
            'rows' => $rows,
            'autoPrint' => false,
            'forExcel' => true,
        ])->render();

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.xls"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    private function toPdf(string $filename, string $title, array $headers, array $rows): Response
    {
        $pdf = Pdf::loadView('backoffice.pharmacy.export-pdf', [
            'title' => $title,
            'headers' => $headers,
            'rows' => $rows,
            'autoPrint' => false,
            'forExcel' => false,
        ])->setPaper('a4', 'landscape');

        return $pdf->download($filename . '.pdf');
    }

    private function toPrint(string $title, array $headers, array $rows): Response
    {
        $html = View::make('backoffice.pharmacy.export-pdf', [
            'title' => $title,
            'headers' => $headers,
            'rows' => $rows,
            'autoPrint' => true,
            'forExcel' => false,
        ])->render();

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }
}
