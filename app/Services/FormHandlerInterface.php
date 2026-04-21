<?php

namespace App\Services;

use App\Models\FormSubmission;

interface FormHandlerInterface
{
    public function handle(FormSubmission $submission, array $payload): void;
}
