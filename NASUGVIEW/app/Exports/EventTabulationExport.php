<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class EventTabulationExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected int $eventId;
    protected array $rows = [];

    public function __construct(int $eventId)
    {
        $this->eventId = $eventId; // kept for filename/context
    }

    public function headings(): array
    {
        return [
            'No.',
            'Name/Codename',
            'Age Group',
            'Sex',
            'Client Type',
            'CC1',
            'CC2',
            'CC3',
            'Overall Rating/ SQD',
            'Responsiveness',
            'Reliability',
            'Access and Facilities',
            'Communication',
            'Costs',
            'Integrity',
            'Assurance',
            'Outcome',
        ];
    }

    public function collection()
    {
        // HARD-CODED dataset (31 rows) to mimic your screenshot
        $ageGroups = ['19 or lower', '20-34', '35-49', '50-64', '65+'];
        $sexes     = ['M', 'F'];
        $clients   = ['Citizen', 'Business', 'Government'];

        for ($i = 1; $i <= 31; $i++) {
            $name = 'Client ' . $i;
            $age  = $ageGroups[$i % count($ageGroups)];
            $sex  = $sexes[$i % 2];
            $ctype= $clients[$i % count($clients)];

            $cc1 = 1; $cc2 = 1; $cc3 = 1;

            $overall        = 5;
            $responsiveness = ($i % 11 === 0) ? 4 : 5;
            $reliability    = ($i % 9  === 0) ? 4 : 5;
            $access         = ($i % 8  === 0) ? 4 : 5;
            $communication  = ($i % 7  === 0) ? 3 : 4; // some 3/4 like your sample
            $costs          = '-';
            $integrity      = ($i % 6  === 0) ? 3 : 4;
            $assurance      = 5;
            $outcome        = 4;

            $this->rows[] = (object)[
                'no'                 => $i,
                'name'               => $name,
                'age_group'          => $age,
                'sex'                => $sex,
                'client_type'        => $ctype,
                'cc1'                => $cc1,
                'cc2'                => $cc2,
                'cc3'                => $cc3,
                'overall'            => $overall,
                'responsiveness'     => $responsiveness,
                'reliability'        => $reliability,
                'access_facilities'  => $access,
                'communication'      => $communication,
                'costs'              => $costs,
                'integrity'          => $integrity,
                'assurance'          => $assurance,
                'outcome'            => $outcome,
            ];
        }

        return collect($this->rows);
    }

    public function map($row): array
    {
        return [
            $row->no,
            $row->name,
            $row->age_group,
            $row->sex,
            $row->client_type,
            $row->cc1,
            $row->cc2,
            $row->cc3,
            $row->overall,
            $row->responsiveness,
            $row->reliability,
            $row->access_facilities,
            $row->communication,
            $row->costs,
            $row->integrity,
            $row->assurance,
            $row->outcome,
        ];
    }
}
