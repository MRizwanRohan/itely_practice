<?php

namespace App\Services\FormHandlers;

use App\Models\FormSubmission;
use App\Services\FormHandlerInterface;

class DefaultFormHandler implements FormHandlerInterface
{
    public function handle(FormSubmission $submission, array $payload): void
    {
        // Default handler does nothing besides allowing form submission storage.
        // You can extend this if you want generic notifications or email behavior.
    }
}
