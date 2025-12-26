<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProductsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{

    public function collection()
    {
        return Product::all();
    }


    public function map($product): array
    {
        return [
            $product->product_code,
            $product->product_name,
            $product->category,
            $product->quantity_per_unit,
            $product->standard_cost,
            $product->list_price,
            $product->discontinued == 1 ? 'Yes' : 'No',
            $product->description,
        ];
    }

    public function headings(): array
    {
        return [
            'Kode Produk',
            'Nama Produk',
            'Kategori',
            'Unit Kemasan',
            'Harga Beli (IDR)',
            'Harga Jual (IDR)',
            'Discontinued?',
            'Deskripsi'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true]],
        ];
    }
}
