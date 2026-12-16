<?php

namespace Tests\Feature;

use App\Enums\ExpenseCategory;
use App\Enums\IncomeCategory;
use App\Enums\UserRole;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\OtherIncome;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TransactionPhotoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function userWithRole(UserRole $role): User
    {
        return User::where('role', $role->value)->firstOrFail();
    }

    public function test_expense_photo_is_stored_privately_and_viewable_by_staff(): void
    {
        Storage::fake('local');
        $bendahara = $this->userWithRole(UserRole::Bendahara);

        $this->actingAs($bendahara)
            ->post(route('admin.expenses.store'), [
                'category' => ExpenseCategory::Operasional->value,
                'description' => 'Pembelian alat tulis',
                'amount' => 125000,
                'expense_date' => now()->toDateString(),
                'payment_method' => 'cash',
                'proof_photo' => UploadedFile::fake()->image('nota.jpg')->size(1024),
            ])
            ->assertRedirect(route('admin.expenses'))
            ->assertSessionHasNoErrors();

        $expense = Expense::where('description', 'Pembelian alat tulis')->sole();
        $this->assertNotNull($expense->proof_photo_path);
        $this->assertStringStartsWith('transaction-photos/expenses/', $expense->proof_photo_path);
        Storage::disk('local')->assertExists($expense->proof_photo_path);

        $photoUrl = route('admin.photos.show', ['type' => 'expense', 'id' => $expense->id]);

        $this->actingAs($bendahara)
            ->get(route('admin.expenses'))
            ->assertOk()
            ->assertSee($photoUrl, false)
            ->assertSee('Foto');

        $this->actingAs($bendahara)
            ->get($photoUrl)
            ->assertOk();

        $this->actingAs($this->userWithRole(UserRole::Pengasuh))
            ->get($photoUrl)
            ->assertOk();

        $inactive = $this->userWithRole(UserRole::Bendahara);
        $inactive->is_active = false;
        $this->actingAs($inactive)->get($photoUrl)->assertNotFound();
    }

    public function test_guest_cannot_view_transaction_photo(): void
    {
        Storage::fake('local');
        $bendahara = $this->userWithRole(UserRole::Bendahara);

        $this->actingAs($bendahara)->post(route('admin.expenses.store'), [
            'category' => ExpenseCategory::Operasional->value,
            'description' => 'Pembelian map',
            'amount' => 50000,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
            'proof_photo' => UploadedFile::fake()->image('nota.png')->size(1024),
        ]);

        $expense = Expense::where('description', 'Pembelian map')->sole();
        $url = route('admin.photos.show', ['type' => 'expense', 'id' => $expense->id]);

        auth()->logout();
        $this->get($url)->assertRedirect(route('admin.login'));
    }

    public function test_other_income_can_be_recorded_with_optional_photo(): void
    {
        Storage::fake('local');

        $this->actingAs($this->userWithRole(UserRole::Bendahara))
            ->post(route('admin.incomes.store'), [
                'category' => IncomeCategory::Donasi->value,
                'description' => 'Donasi pembangunan asrama',
                'amount' => 1000000,
                'income_date' => now()->toDateString(),
                'payment_method' => 'transfer',
                'transfer_channel' => 'BSI',
                'source' => 'H. Mahmud',
                'proof_photo' => UploadedFile::fake()->image('transfer.webp')->size(1024),
            ])
            ->assertRedirect(route('admin.incomes'))
            ->assertSessionHasNoErrors();

        $income = OtherIncome::where('description', 'Donasi pembangunan asrama')->sole();
        $this->assertNotNull($income->proof_photo_path);
        $this->assertStringStartsWith('transaction-photos/incomes/', $income->proof_photo_path);
        Storage::disk('local')->assertExists($income->proof_photo_path);

        $this->actingAs($this->userWithRole(UserRole::Bendahara))
            ->get(route('admin.incomes'))
            ->assertOk()
            ->assertSee(route('admin.photos.show', ['type' => 'income', 'id' => $income->id]), false);
    }

    public function test_student_payment_can_be_recorded_with_optional_photo(): void
    {
        Storage::fake('local');
        $bendahara = $this->userWithRole(UserRole::Bendahara);
        $invoice = Invoice::where('status', 'unpaid')->firstOrFail();

        $this->actingAs($bendahara)
            ->post(route('admin.cashier.store'), [
                'invoice_id' => $invoice->id,
                'amount_paid' => min(100000, (float) $invoice->remaining_amount),
                'payment_method' => 'cash',
                'received_from' => 'Bpk. Uji Foto',
                'proof_photo' => UploadedFile::fake()->image('pembayaran.jpg')->size(1024),
            ])
            ->assertSessionHasNoErrors();

        $payment = Payment::where('received_from', 'Bpk. Uji Foto')->sole();
        $this->assertNotNull($payment->proof_photo_path);
        $this->assertStringStartsWith('transaction-photos/payments/', $payment->proof_photo_path);
        Storage::disk('local')->assertExists($payment->proof_photo_path);

        $this->actingAs($bendahara)
            ->get(route('admin.transactions'))
            ->assertOk()
            ->assertSee(route('admin.photos.show', ['type' => 'payment', 'id' => $payment->id]), false);
    }

    public function test_proof_photo_must_be_image_and_at_most_five_megabytes(): void
    {
        Storage::fake('local');
        $bendahara = $this->userWithRole(UserRole::Bendahara);

        $payload = [
            'category' => ExpenseCategory::Operasional->value,
            'description' => 'Pembelian kipas angin',
            'amount' => 350000,
            'expense_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ];

        $this->actingAs($bendahara)
            ->post(route('admin.expenses.store'), $payload + [
                'proof_photo' => UploadedFile::fake()->image('terlalu-besar.jpg')->size(5121),
            ])
            ->assertSessionHasErrors('proof_photo');

        $this->actingAs($bendahara)
            ->post(route('admin.expenses.store'), $payload + [
                'proof_photo' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('proof_photo');

        $this->assertSame(0, Expense::where('description', 'Pembelian kipas angin')->count());
        $this->assertSame([], Storage::disk('local')->allFiles('transaction-photos/expenses'));
    }
}
