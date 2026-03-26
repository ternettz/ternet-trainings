<?php

namespace Database\Seeders;

use App\Models\Institution;
use Illuminate\Database\Seeder;

class InstitutionSeeder extends Seeder
{
    /**
     * Seed Tanzanian universities and research institutions.
     */
    public function run(): void
    {
        collect([
            'University of Dar es Salaam (UDSM)',
            'Sokoine University of Agriculture (SUA)',
            'Open University of Tanzania (OUT)',
            'State University of Zanzibar (SUZA)',
            'Mzumbe University (MU)',
            'Nelson Mandela African Institution of Science and Technology (NM-AIST)',
            'Muhimbili University of Health and Allied Sciences (MUHAS)',
            'Ardhi University (ARU)',
            'University of Dodoma (UDOM)',
            'Mbeya University of Science and Technology (MUST)',
            'Moshi Cooperative University (MoCU)',
            'Mwalimu Nyerere University of Agriculture and Technology (MNUAT)',
            'National Institute for Medical Research (NIMR)',
            'Tanzania Agricultural Research Institute (TARI)',
            'Tanzania Fisheries Research Institute (TAFIRI)',
            'Tanzania Industrial Research and Development Organization (TIRDO)',
            'Tanzania Commission for Science and Technology (COSTECH)',
            'Ifakara Health Institute (IHI)',
            'Tanzania Wildlife Research Institute (TAWIRI)',
            'Tropical Pesticides Research Institute (TPRI)',
        ])->each(function (string $name): void {
            Institution::query()->updateOrCreate(
                ['name' => $name],
                ['name' => $name],
            );
        });
    }
}
