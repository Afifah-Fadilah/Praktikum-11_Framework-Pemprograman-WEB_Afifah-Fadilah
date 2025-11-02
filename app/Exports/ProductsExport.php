<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use Barryvdh\DomPDF\Facade\Pdf;
use Spatie\Browsershot\Browsershot;
use Illuminate\Support\Facades\File;

class ProductsExport implements FromCollection, WithHeadings, WithEvents
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //
        return Product::all();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Unit',
            'Category',
            'Description',
            'Stock',
            'Supplier',
            'Created At',
            'Updated At',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Tambahkan 2 baris di atas untuk judul
                $sheet->insertNewRowBefore(1,2);

                // Judul laporan
                $sheet->setCellValue('A1', 'PT ELEKTRONiKIT');
                $sheet->setCellValue('A2', 'Rekap Stock Product HP, TAB, LAPTOP');

                 // Gabungkan sel judul
                $sheet->mergeCells('A1:I1');
                $sheet->mergeCells('A2:I2');

                 // Styling judul
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
                $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(13);
                $sheet->getStyle('A1:A2')->getAlignment()->setHorizontal('center');

                // Style untuk header kolom 
                $style = $sheet->getStyle('A3:I3');
                $style->getFont()->setBold(true);
                $style->getAlignment()->setHorizontal(horizontalAlignment: 'center');
                $style->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('ADD8E6');
                
            },
        ];
    }
    public static function exportToPDF()
    {
        $products = Product::all();

        $pdf = Pdf::loadView('products-export', compact('products'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('products.pdf');
    }
        public static function exportToJPG()
    {
        $products = Product::all();

        $html = view('products-export', compact('products'))
            ->with('isJPG', true)
            ->render();

        $jpgPath = public_path('products.jpg');

            // Screenshot view menjadi gambar JPG
        Browsershot::html($html)
            ->windowSize(1920, 1080)
            ->timeout(120)
            ->save($jpgPath);

        return response()->download($jpgPath)->deleteFileAfterSend(true);

    }
    
}
