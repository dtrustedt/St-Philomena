<?php

namespace App\Services\Payments;

use App\Models\Application;
use App\Models\Invoice;

class InvoiceService
{
    public function generateApplicationInvoice(Application $application): Invoice
    {
        return Invoice::create([
            'application_id' => $application->id,
            'user_id' => $application->user_id,
            'invoice_number' => 'INV-APP-'.time().'-'.$application->id,
            'status' => 'unpaid',
            'amount' => 25000,
            'balance' => 25000,
            'fee_category' => 'application_fee',
        ]);
    }
}
