<?php

namespace Tests\Feature;

use App\Models\Invoice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_list_of_invoices(): void
    {
        Invoice::factory()->count(3)->create();

        $response = $this->getJson('/api/invoices');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'number',
                        'supplier_name',
                        'gross_amount',
                        'status',
                        'due_date',
                    ],
                ],
            ]);
    }

    public function test_can_get_single_invoice(): void
    {
        $invoice = Invoice::factory()->create();

        $response = $this->getJson("/api/invoices/{$invoice->id}");

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $invoice->id,
                    'number' => $invoice->number,
                ],
            ]);
    }

    public function test_can_create_invoice(): void
    {
        $data = [
            'number' => 'INV-001',
            'supplier_name' => 'Test Supplier',
            'supplier_tax_id' => '1234567890',
            'net_amount' => 1000.00,
            'vat_amount' => 200.00,
            'gross_amount' => 1200.00,
            'currency' => 'UAH',
            'status' => 'pending',
            'issue_date' => '2024-01-01',
            'due_date' => '2024-01-31',
        ];

        $response = $this->postJson('/api/invoices', $data);

        $response->assertStatus(201)
            ->assertJson([
                'data' => [
                    'number' => 'INV-001',
                    'supplier_name' => 'Test Supplier',
                ],
            ]);

        $this->assertDatabaseHas('invoices', [
            'number' => 'INV-001',
        ]);
    }

    public function test_cannot_create_invoice_with_invalid_amounts(): void
    {
        $data = [
            'number' => 'INV-002',
            'supplier_name' => 'Test Supplier',
            'supplier_tax_id' => '1234567890',
            'net_amount' => 1000.00,
            'vat_amount' => 200.00,
            'gross_amount' => 1500.00,
            'currency' => 'UAH',
            'status' => 'pending',
            'issue_date' => '2024-01-01',
            'due_date' => '2024-01-31',
        ];

        $response = $this->postJson('/api/invoices', $data);

        $response->assertStatus(422);
    }

    public function test_can_update_pending_invoice(): void
    {
        $invoice = Invoice::factory()->create(['status' => 'pending']);

        $data = [
            'net_amount' => 2000.00,
            'vat_amount' => 400.00,
            'gross_amount' => 2400.00,
        ];

        $response = $this->putJson("/api/invoices/{$invoice->id}", $data);

        $response->assertStatus(200);

        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'net_amount' => 2000.00,
            'gross_amount' => 2400.00,
        ]);
    }

    public function test_cannot_update_approved_invoice(): void
    {
        $invoice = Invoice::factory()->create(['status' => 'approved']);

        $data = [
            'net_amount' => 2000.00,
        ];

        $response = $this->putJson("/api/invoices/{$invoice->id}", $data);

        $response->assertStatus(422);
    }
}
