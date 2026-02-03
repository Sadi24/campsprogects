<?php

namespace App\Imports;

use App\Models\Beneficiary;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;


class BeneficiariesImport implements
    ToCollection,
    WithHeadingRow,
    SkipsEmptyRows
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */

    use SkipsFailures;
    protected $campId;


    public function __construct($campId)
    {
        $this->campId = $campId;
    }


    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $head      = $row['asm_rb_alasr_rbaaay'] ?? null;
            $id        = $row['hoy_rb_alasr'] ?? null;
            $wife_name = $row['asm_alzog_rbaaay'] ?? null;
            $wife_id   = $row['rkm_hoy_alzog'] ?? null;
            $members   = $row['aadd_alafrad'] ?? null;
            $phone     = $row['rkm_alatsal'] ?? null;


            if (!$head || !$id || !$phone) continue;
            if (!$members) {
                $members = 0;
            }
            if (!Beneficiary::where('ID_NUM', $id)->exists()) {

                Beneficiary::create([
                    'HEAD_OF_FAMILY_NAME' => $head,
                    'ID_NUM'              => $id,
                    'WIFE_NAME'           => $wife_name,
                    'WIFE_ID_NUM'         => $wife_id,
                    'NUMBER_OF_MEMBERS'   => $members,
                    'PHONE_NUMBER'        => $phone,
                    'BENFICIARY_STATUS'   => '1',
                    'camp_id'             => $this->campId,
                ]);
            }
        }
    }
}
