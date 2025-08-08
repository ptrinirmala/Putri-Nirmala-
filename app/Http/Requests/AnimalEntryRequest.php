<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AnimalEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ubah jika pakai policy nanti
    }

    public function rules(): array
    {
        return [
            'animal_id'   => 'required|exists:animals,id',
            'entry_date'  => 'required|date',
            'origin'      => 'required|string|max:255',
            'condition'   => 'required|string|max:255',
            'jumlah'      => 'required|integer|min:1',
            'notes'       => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'animal_id.required' => 'Pilih nama hewan.',
            'animal_id.exists'   => 'Hewan tidak valid.',
            'entry_date.required'=> 'Tanggal masuk wajib diisi.',
            'origin.required'    => 'Asal wajib diisi.',
            'condition.required' => 'Kondisi wajib diisi.',
            'jumlah.required'    => 'Jumlah hewan wajib diisi.', // ✅ Pesan validasi
            'jumlah.integer'     => 'Jumlah harus berupa angka.',
            'jumlah.min'         => 'Jumlah minimal 1 ekor.',
        ];
    }
}
