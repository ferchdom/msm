<?php

namespace App\Infrastructure\Service;

use App\Application\Shared\Exception\RequestValidationException;
use App\Application\Shared\Service\RequestAssertionInterface;
use Ds\Map;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class RequestAssertionService implements RequestAssertionInterface
{
    private Map $errors;

    public function __construct(
        private readonly ValidatorInterface $validator
    ) {
        $this->errors = new Map();
    }

    public function validate(object $request): RequestAssertionInterface
    {
        $constraints = $this->validator->validate($request);

        if ($constraints->count() > 0) {
             foreach ($constraints as $constraint) {
                 $this->errors->put($constraint->getPropertyPath(), $constraint->getMessage());
             }
        }

        return $this;
    }

    public function throw(): void
    {
        if (!$this->errors->isEmpty()) {
            throw new RequestValidationException($this->errors);
        }
    }
}
