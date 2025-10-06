<?php

namespace App\Services;

use App\Models\Sensor;
use App\Models\SensorAssign;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportService
{
    private const HEADERS = ['No', 'Date Time', 'Sensor Value'];
    private const HEADERS_STYLE = [
        'font' => [
            'bold' => true,
        ],
        'alignment' => [
            'horizontal' => Alignment::HORIZONTAL_CENTER,
            'vertical' => Alignment::VERTICAL_CENTER,
        ],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'color' => [
                'rgb' => '83f898',
            ]
        ],
        'borders' => [
            'allBorders' => [
                'borderStyle' => Border::BORDER_THIN,
                'color' => [
                    'rgb' => '000000',
                ]
            ]
        ]
    ];

    public function generate($user, $start = null, $end = null): StreamedResponse
    {
        $sensorData = $user->role == 'admin' ? $this->getAdminData($start, $end) : $this->getUserData($user, $start, $end);
        $writer = $this->generateFile($sensorData);

        $response = new StreamedResponse();
        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment;filename="report_' . (new \DateTime())->getTimestamp() . '.xlsx"');
        $response->setPrivate();
        $response->headers->addCacheControlDirective('no-cache', true);
        $response->headers->addCacheControlDirective('must-revalidate', true);
        $response->setCallback(function () use ($writer) {
            $writer->save('php://output');
        });

        return $response;
    }

    private function getAdminData($start, $end): array
    {
        $result = array();
        $sensors = Sensor::all();
        foreach ($sensors as $sensor) {
            if ($start != null && $end != null) {
                $startDate = new \DateTime("@$start");
                $endDate = new \DateTime("@$end");
                $startDate->setTimezone(new \DateTimeZone('Asia/Jakarta'));
                $endDate->setTimezone(new \DateTimeZone('Asia/Jakarta'));
                $data = $sensor->sensorData()->whereBetween(
                    'created_at',
                    [$startDate, $endDate]
                )->get();
            } elseif ($start != null) {
                $startDate = new \DateTime("@$start");
                $startDate->setTimezone(new \DateTimeZone('Asia/Jakarta'));
                $data = $sensor->sensorData()->where(
                    'created_at',
                    '>=',
                    $startDate
                )->get();
            } elseif ($end != null) {
                $endDate = new \DateTime("@$end");
                $endDate->setTimezone(new \DateTimeZone('Asia/Jakarta'));
                $data = $sensor->sensorData()->where(
                    'created_at',
                    '<=',
                    $endDate
                )->get();
            } else {
                $data = $sensor->sensorData()->get();
            }
            $result[] = [
                'name' => $sensor->name,
                'description' => $sensor->description,
                'data' => $data->toArray()
            ];
        }

        return $result;
    }

    private function getUserData($user, $start, $end): array
    {
        $result = array();
        $sensors = array();
        $assign = SensorAssign::where('user_id', $user->id)->get();
        foreach ($assign as $a) {
            $sensors[] = $a->sensor()->get()->first();
        }
        foreach ($sensors as $sensor) {
            if ($start != null && $end != null) {
                $startDate = new \DateTime("@$start");
                $endDate = new \DateTime("@$end");
                $startDate->setTimezone(new \DateTimeZone('Asia/Jakarta'));
                $endDate->setTimezone(new \DateTimeZone('Asia/Jakarta'));
                $data = $sensor->sensorData()->whereBetween(
                    'created_at',
                    [$startDate, $endDate]
                )->get();
            } elseif ($start != null) {
                $startDate = new \DateTime("@$start");
                $startDate->setTimezone(new \DateTimeZone('Asia/Jakarta'));
                $data = $sensor->sensorData()->where(
                    'created_at',
                    '>=',
                    $startDate
                )->get();
            } elseif ($end != null) {
                $endDate = new \DateTime("@$end");
                $endDate->setTimezone(new \DateTimeZone('Asia/Jakarta'));
                $data = $sensor->sensorData()->where(
                    'created_at',
                    '<=',
                    $endDate
                )->get();
            } else {
                $data = $sensor->sensorData()->get();
            }
            $result[] = [
                'name' => $sensor->name,
                'description' => $sensor->description,
                'data' => $data->toArray()
            ];
        }

        return $result;
    }

    private function generateFile($data): Xlsx
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);
        foreach($data as $d) {
            $worksheet = new Worksheet($spreadsheet, $d['name']);
            $worksheet->setCellValue('B2', $d['description']);

            $idxHeader = 2;
            foreach (self::HEADERS as $h) {
                $worksheet->setCellValue(
                    Coordinate::stringFromColumnIndex($idxHeader) . '4',
                    $h
                );
                $idxHeader++;
            }

            for ($i = 1; $i <= count($d['data']); $i++) {
                $worksheet->setCellValue(
                    'B' . ($i + 4),
                    $i
                );
                $date = (new \DateTime($d['data'][$i-1]['created_at']));
                $date->setTimezone(new \DateTimeZone('Asia/Jakarta'));
                $worksheet->setCellValue(
                    'C' . ($i + 4),
                    $date->format('d M Y H:i:s')
                );
                $worksheet->setCellValue(
                    'D' . ($i + 4),
                    $d['data'][$i-1]['value']
                );
            }
            $worksheet->getColumnDimension('C')->setWidth(25);
            $worksheet->getColumnDimension('D')->setWidth(15);
            $worksheet->getRowDimension('4')->setRowHeight(20);
            $worksheet->getRowDimension('2')->setRowHeight(30);

            $spreadsheet->addSheet($worksheet);
        }
        $sheets = $spreadsheet->getAllSheets();
        foreach ($sheets as $sheet) {
            $sheet->getStyle('B4:D4')->applyFromArray(self::HEADERS_STYLE);
            $sheet->mergeCells('B2:D2', Worksheet::MERGE_CELL_CONTENT_MERGE)->getStyle('B2:D2')->applyFromArray([
                'font' => [
                    'bold' => true,
                    'size' => 16,
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);
        }

        return new Xlsx($spreadsheet);
    }
}
