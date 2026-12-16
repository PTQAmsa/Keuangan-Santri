<?php

namespace App\Http\Controllers\Admin;

use App\Models\Expense;
use App\Models\OtherIncome;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Menyajikan foto bukti transaksi hanya kepada pengurus yang sudah login.
 */
class TransactionPhotoController
{
    public function show(Request $request, string $type, int $id)
    {
        abort_unless($request->user()?->is_active, 404);

        $record = match ($type) {
            'payment' => Payment::find($id),
            'income' => OtherIncome::find($id),
            'expense' => Expense::find($id),
            default => null,
        };

        abort_if($record === null || empty($record->proof_photo_path), 404);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($record->proof_photo_path), 404);

        return $disk->response($record->proof_photo_path, null, [], 'inline');
    }
}
