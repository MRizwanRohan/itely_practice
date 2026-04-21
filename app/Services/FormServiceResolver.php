<?php

namespace App\Services;

use App\Models\Form;
use App\Services\FormHandlers\DefaultFormHandler;
use RuntimeException;

class FormServiceResolver
{
    public function resolve(Form $form): FormHandlerInterface
    {
        $services = config('form-services', []);
        $serviceClass = $services[$form->service->slug] ?? null;

        if (!$serviceClass || !class_exists($serviceClass)) {
            return app(DefaultFormHandler::class);
        }

        $handler = app($serviceClass);

        if (!$handler instanceof FormHandlerInterface) {
            throw new RuntimeException(sprintf('Form handler "%s" must implement %s.', $serviceClass, FormHandlerInterface::class));
        }

        return $handler;
    }
}
