<?php

namespace Database\Seeders;

use App\Models\Invoice;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        // Очистка таблиці (обережно на production)
        Invoice::query()->delete();

        // Створюємо 20 реалістичних інвойсів
        Invoice::factory()->count(20)->create();
    }
}
