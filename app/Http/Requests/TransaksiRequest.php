<?php

namespace App\Http\Requests;

use App\Models\Produk;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class TransaksiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items'             => ['required', 'array', 'min:1'],
            'items.*.produk_id' => ['required', 'exists:produk,id_produk'],
            'items.*.jumlah'    => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required'                => 'Tambahkan minimal 1 produk.',
            'items.min'                     => 'Tambahkan minimal 1 produk.',
            'items.*.produk_id.required'    => 'Pilih produk.',
            'items.*.produk_id.exists'      => 'Produk tidak ditemukan.',
            'items.*.jumlah.required'       => 'Jumlah wajib diisi.',
            'items.*.jumlah.min'            => 'Jumlah minimal 1.',
        ];
    }

    /**
     * Validasi stok untuk setiap item.
     * Juga mendeteksi produk duplikat dalam satu transaksi.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $items = $this->input('items', []);
            $produkIds = [];

            foreach ($items as $index => $item) {
                $produkId = $item['produk_id'] ?? null;
                $jumlah   = (int) ($item['jumlah'] ?? 0);

                if (! $produkId) continue;

                // Cek duplikat produk
                if (in_array($produkId, $produkIds)) {
                    $validator->errors()->add(
                        "items.{$index}.produk_id",
                        'Produk ini sudah ditambahkan. Ubah jumlahnya saja.'
                    );
                    continue;
                }

                $produkIds[] = $produkId;

                // Cek stok
                $produk = Produk::find($produkId);
                if ($produk && $jumlah > $produk->stok) {
                    $validator->errors()->add(
                        "items.{$index}.jumlah",
                        "Stok tidak mencukupi. Tersedia: {$produk->stok}."
                    );
                }
            }
        });
    }
}
