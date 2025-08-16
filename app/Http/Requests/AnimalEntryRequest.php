<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Storage;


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
            'photo'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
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
            'jumlah.required'    => 'Jumlah hewan wajib diisi.',
            'jumlah.integer'     => 'Jumlah harus berupa angka.',
            'jumlah.min'         => 'Jumlah minimal 1 ekor.',
        ];
    }
}
