<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
class BeneficiariesExport implements FromCollection,
    WithHeadings,
    WithStyles,
    ShouldAutoSize,
    WithEvents
{
    /**
    * @return \Illuminate\Support\Collection
    */
 protected $beneficiaries;

    public function __construct($beneficiaries)
    {
        $this->beneficiaries = $beneficiaries;
    }

    public function collection()
    {
        return $this->beneficiaries->map(function ($item) {
            return [
                'ID' => $item->id,
                'اسم رب الأسرة' => $item->HEAD_OF_FAMILY_NAME,
                'رقم الهوية' => $item->ID_NUM,
                'رقم الهاتف' => $item->PHONE_NUMBER,
                'المشروع' => $item->projects->first()->PROJECT_NAME ?? 'لم يستفد',
                'المخيم' => $item->camp->CAMP_NAME ?? '',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'اسم رب الأسرة',
            'رقم الهوية',
            'رقم الهاتف',
            'المشروع',
            'المخيم',
        ];
    }

    /**
     * تنسيق الصف الأول (العناوين)
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [ // الصف الأول
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '2F75B5'], // أزرق
                ],
            ],
        ];
    }

    /**
     * تنسيقات إضافية بعد إنشاء الملف
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();

                // محاذاة كل الخلايا للوسط
                $sheet->getStyle("A1:$highestColumn$highestRow")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // حدود الجدول
                $sheet->getStyle("A1:$highestColumn$highestRow")
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                // اتجاه الورقة من اليمين لليسار (عربي)
                $sheet->setRightToLeft(true);

                // ارتفاع صف العناوين
                $sheet->getRowDimension(1)->setRowHeight(30);
            }
        ];
    }
}
