<?php

namespace App\Jobs;

use App\Models\Invoice;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class GenerateInvoice implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $paymentId) {}

    public function handle(): void
    {
        $payment = Payment::withoutGlobalScopes()->with(['booking.service', 'business'])->find($this->paymentId);

        if (! $payment || $payment->status !== 'paid') {
            return;
        }

        $number = 'INV-'.now()->format('Ym').'-'.str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT);

        $pdf = Pdf::loadView('emails.invoice', ['payment' => $payment, 'number' => $number]);
        $path = "invoices/{$number}.pdf";
        Storage::disk('public')->put($path, $pdf->output());

        Invoice::updateOrCreate(
            ['payment_id' => $payment->id],
            ['number' => $number, 'pdf_path' => $path],
        );
    }
}
