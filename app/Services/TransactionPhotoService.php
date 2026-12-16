<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Penyimpanan foto bukti transaksi keuangan di disk privat.
 *
 * Database hanya menyimpan path file. Foto tidak dapat diakses langsung dari
 * URL publik dan hanya disajikan lewat route admin yang sudah login.
 */
class TransactionPhotoService
{
    public const DISK = 'local';

    public const MAX_KILOBYTES = 5120;

    /**
     * Aturan validasi foto bukti opsional (maksimal 5 MB).
     *
     * @return array<int, string>
     */
    public static function rules(): array
    {
        return [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:'.self::MAX_KILOBYTES,
        ];
    }

    /**
     * Pesan kesalahan validasi foto bukti.
     *
     * @return array<string, string>
     */
    public static function messages(): array
    {
        return [
            'proof_photo.image' => 'Foto bukti harus berupa gambar.',
            'proof_photo.mimes' => 'Format foto bukti harus JPG, PNG, atau WebP.',
            'proof_photo.max' => 'Ukuran foto bukti maksimal 5 MB.',
            'proof_photo.uploaded' => 'Foto bukti gagal diunggah. Pastikan ukurannya tidak melebihi 5 MB.',
        ];
    }

    /**
     * Simpan foto ke folder privat sesuai jenis transaksi.
     */
    public function store(UploadedFile $file, string $folder): string
    {
        return $file->store('transaction-photos/'.$folder, self::DISK);
    }

    public function delete(?string $path): void
    {
        if ($path !== null && $path !== '') {
            Storage::disk(self::DISK)->delete($path);
        }
    }
}
