<?php

namespace App\Exports;

use App\Models\Attendee;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendeesExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    protected Attendee $attendee;

    public function __construct(Attendee $attendee)
    {
        $this->attendee = $attendee;
    }

    public function collection(): Collection
    {
        $this->attendee->load('registration.event');

        $totalEvents = $this->attendee->registration->count();

        // Groups all events into a single cell, one below the other
        $eventsDetail = $this->attendee->registration->map(function ($reg) {
            if (!$reg->event) return null;
            $date = \Carbon\Carbon::parse($reg->event->start_date)->format('Y-m-d');
            return "• {$reg->event->name} ({$date} - {$reg->event->location})";
        })->filter()->implode("\n");

        return collect([
            [
                $this->attendee->id,
                $this->attendee->name,
                $this->attendee->last_name,
                $this->attendee->email,
                $this->attendee->phone,
                $totalEvents,
                $eventsDetail ?: 'No registered events',
                $this->attendee->status ? 'Active' : 'Inactive',
            ]
        ]);
    }

    public function headings(): array
    {
        return ['ID', 'First Name', 'Last Name', 'Email', 'Phone', 'Total Events', 'Registered Events', 'Status'];
    }

    public function styles(Worksheet $sheet): array
    {
        // Enables line breaks in column G (Registered Events) and aligns to the top
        $sheet->getStyle('G2')->getAlignment()->setWrapText(true);
        $sheet->getStyle('A2:H2')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);

        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
