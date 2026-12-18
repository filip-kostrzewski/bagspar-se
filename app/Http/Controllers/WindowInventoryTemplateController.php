<?php

namespace App\Http\Controllers;

use Symfony\Component\HttpFoundation\StreamedResponse;

class WindowInventoryTemplateController extends Controller
{
    /**
     * Download a semicolon-separated CSV template that opens correctly in Swedish Excel.
     */
    public function __invoke(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'wb');

            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");

            foreach ($this->rows() as $row) {
                fputcsv($handle, $row, ';', '"', '\\');
            }

            fclose($handle);
        }, 'fonsterinventering-mall-bagspar.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return list<list<string>>
     */
    private function rows(): array
    {
        return [
            [
                'Fönster-ID',
                'Byggnad/Våning',
                'Rum/Väderstreck',
                'Typ/Antal bågar',
                'Ca byggår',
                'Karm – skick',
                'Båge – skick',
                'Glas – typ & skick',
                'Kitt & färg',
                'Beslag & tätningslist',
                'Prioritet (1-3)',
                'Åtgärdsförslag',
                'Foto-ID',
                'Anteckning',
            ],
            [
                'F-101',
                'Hus A, plan 2',
                'Kök, söder',
                'Kopplat 2-luftsfönster, 4 bågar',
                '1928',
                'God, mindre färgsläpp',
                'God, något glapp i hörn',
                'Enkelglas, 1 spricka i nedre ruta inre båge',
                'Kitt sprucket på sydsidan, färg flagnar',
                'Spanjolett hel, saknar tätningslist',
                '2',
                'Kitta om, skrapa och måla, ersätt ruta, lägg ny tätningslist',
                'F-101-1, F-101-2',
                'Fönstret går att öppna men sluter dåligt',
            ],
            [
                'F-102',
                'Hus A, plan 2',
                'Sovrum, norr',
                '1+1-fönster, 2 bågar',
                '1928',
                'God',
                'Begynnande röta i bottenstycke på yttre båge',
                'Enkelglas, hela rutor',
                'Kitt släpper, färg sliten på nederdel',
                'Gångjärn rostiga, tätningslist hel',
                '1',
                'Lagningsspackla eller byt bottenstycke, kitta och måla',
                'F-102-1, F-102-2',
                'Kontrollera karmens undersida när bågen är avtagen',
            ],
        ];
    }
}
