<?php

namespace Tests\Feature\Transaction;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TransactionUploadTest extends TestCase
{
    use RefreshDatabase;

    private function validData(int $categoryId): array
    {
        return [
            'description' => 'Compra com comprovante',
            'amount'      => '250.00',
            'date'        => '2026-06-21',
            'type'        => 'expense',
            'category_id' => $categoryId,
        ];
    }

    public function test_user_can_upload_receipt_when_creating_transaction(): void
    {
        $disk = Storage::fake('public');

        $user     = User::factory()->create();
        $category = Category::factory()->expense()->create();
        $file     = UploadedFile::fake()->image('receipt.jpg');

        $this->actingAs($user)->post(
            route('transactions.store'),
            array_merge($this->validData($category->id), ['file' => $file])
        );

        $transaction = Transaction::first();

        $this->assertNotNull($transaction->file);
        $disk->assertExists('receipts/' . $transaction->file);
    }

    public function test_transaction_is_created_without_file_when_none_uploaded(): void
    {
        Storage::fake('public');

        $user     = User::factory()->create();
        $category = Category::factory()->expense()->create();

        $this->actingAs($user)->post(
            route('transactions.store'),
            $this->validData($category->id)
        );

        $this->assertNull(Transaction::first()->file);
    }

    public function test_old_receipt_is_deleted_when_replaced_on_update(): void
    {
        $disk = Storage::fake('public');

        $user     = User::factory()->create();
        $category = Category::factory()->expense()->create();

        $transaction = Transaction::factory()->expense()->for($user)->for($category)->create([
            'file' => 'old-receipt.jpg',
        ]);

        $disk->put('receipts/old-receipt.jpg', 'old content');

        $newFile = UploadedFile::fake()->image('new-receipt.jpg');

        $this->actingAs($user)->put(
            route('transactions.update', $transaction),
            array_merge($this->validData($category->id), ['file' => $newFile])
        );

        $disk->assertMissing('receipts/old-receipt.jpg');

        $transaction->refresh();
        $disk->assertExists('receipts/' . $transaction->file);
    }

    public function test_receipt_is_deleted_from_disk_when_transaction_is_deleted(): void
    {
        $disk = Storage::fake('public');

        $user     = User::factory()->create();
        $category = Category::factory()->expense()->create();

        $transaction = Transaction::factory()->expense()->for($user)->for($category)->create([
            'file' => 'receipt-to-delete.jpg',
        ]);

        $disk->put('receipts/receipt-to-delete.jpg', 'content');

        $this->actingAs($user)->delete(route('transactions.destroy', $transaction));

        $disk->assertMissing('receipts/receipt-to-delete.jpg');
    }

    public function test_no_file_is_left_on_disk_when_transaction_without_receipt_is_deleted(): void
    {
        Storage::fake('public');

        $user     = User::factory()->create();
        $category = Category::factory()->expense()->create();

        $transaction = Transaction::factory()->expense()->for($user)->for($category)->create([
            'file' => null,
        ]);

        $this->actingAs($user)
            ->delete(route('transactions.destroy', $transaction))
            ->assertRedirect(route('transactions.index'));
    }

    public function test_file_validation_rejects_invalid_mime_types(): void
    {
        Storage::fake('public');

        $user     = User::factory()->create();
        $category = Category::factory()->expense()->create();
        $file     = UploadedFile::fake()->create('malware.exe', 100, 'application/octet-stream');

        $this->actingAs($user)
            ->post(
                route('transactions.store'),
                array_merge($this->validData($category->id), ['file' => $file])
            )
            ->assertSessionHasErrors('file');

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_file_validation_rejects_files_over_2mb(): void
    {
        Storage::fake('public');

        $user     = User::factory()->create();
        $category = Category::factory()->expense()->create();
        $file     = UploadedFile::fake()->image('large.jpg')->size(3000);

        $this->actingAs($user)
            ->post(
                route('transactions.store'),
                array_merge($this->validData($category->id), ['file' => $file])
            )
            ->assertSessionHasErrors('file');
    }
}
