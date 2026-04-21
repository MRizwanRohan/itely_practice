<?php

namespace App\Services\FormHandlers;

use App\Models\FormSubmission;
use App\Services\FormHandlerInterface;
use Illuminate\Support\Facades\Log;

class BookingService implements FormHandlerInterface
{
    public function handle(FormSubmission $submission, array $payload): void
    {
        Log::info('Booking form submission handled.', [
            'submission_id' => $submission->id,
            'form_id' => $submission->form_id,
            'payload' => $payload,
        ]);
    }
}
