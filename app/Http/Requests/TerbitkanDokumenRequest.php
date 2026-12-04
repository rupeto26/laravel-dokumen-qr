<?php

namespace App\Http\Requests;

use App\Enums\JenisDokumen;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TerbitkanDokumenRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'jenis' => ['required', Rule::enum(JenisDokumen::class)],
            'perihal' => ['required', 'string', 'max:200'],
            'isi' => ['required', 'string', 'max:5000'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'penandatangan_nama' => ['required', 'string', 'max:120'],
            'penandatangan_jabatan' => ['required', 'string', 'max:120'],
        ];
    }

    public function attributes(): array
    {
        return [
            'penandatangan_nama' => 'nama penandatangan',
            'penandatangan_jabatan' => 'jabatan penandatangan',
        ];
    }
}
