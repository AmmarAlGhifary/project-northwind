<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OrdersExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return Order::with(['customer', 'employee', 'shipper', 'orderStatus'])->get();
    }

    public function map($order): array
    {
        return [
            $order->id,
            $order->customer->company ?? $order->customer->first_name ?? '-', 
            $order->employee->first_name . ' ' . $order->employee->last_name,
            \Carbon\Carbon::parse($order->order_date)->format('d M Y'),
            $order->shipper->company ?? '-',
            $order->orderStatus->status_name ?? 'Unknown',
        ];
    }

    public function headings(): array
    {
        return [
            'Order ID',
            'Customer',
            'Employee (Sales)',
            'Order Date',
            'Shipped By',
            'Status'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
