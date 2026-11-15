<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\User;

class UniqueEmailValidator extends ConstraintValidator
{
  public function __construct(
    protected readonly EntityManagerInterface $entityManager,
  ) {}

  public function validate(
    mixed $value,
    Constraint $constraint,
  ): void {
    if (!$constraint instanceof UniqueEmail) {
      throw new UnexpectedTypeException($constraint, UniqueEmail::class);
    }

    if (!$value instanceof User) {
      return;
    }

    $email = $value->getNewEmail() ?: $value->getEmail();

    $entity = $this->entityManager
      ->getRepository(User::class)
      ->createQueryBuilder('e')
      ->andWhere('e.email = :email')
      ->orWhere('e.newEmail = :email AND e.newEmailExpires > :now')
      ->setParameter('email', $email)
      ->setParameter('now', new \DateTimeImmutable())
      ->setMaxResults(1)
      ->getQuery()
      ->getOneOrNullResult();

    if ($entity && $entity !== $value) {
      $this->context
        ->buildViolation($constraint->message)
        ->addViolation();
    }
  }
}
