<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_CLASS)]
class UniqueEmail extends Constraint
{
  public string $message = 'unique.email';

  public function getTargets(): string
  {
    return self::CLASS_CONSTRAINT;
  }
}
