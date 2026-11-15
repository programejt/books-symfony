<?php

namespace Test\Validator;

use App\Validator\UniqueEmailValidator;
use App\Repository\UserRepository;
use App\Validator\UniqueEmail;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;
use App\Entity\User;
use PHPUnit\Framework\MockObject\MockObject;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Query;

final class UniqueEmailValidatorTest extends ConstraintValidatorTestCase
{
  use \Test\Helper\IncorrectConstraintTrait;

  private MockObject&EntityManagerInterface $entityManager;

  protected function createValidator(): UniqueEmailValidator
  {
    $this->entityManager = $this->createMock(EntityManagerInterface::class);

    return new UniqueEmailValidator(
      $this->entityManager,
    );
  }

  public function testNullIsValid(): void
  {
    $this->validator->validate(null, $this->getConstraint());

    $this->assertNoViolation();
  }

  public function testEntityFound(): void
  {
    $value = new User();

    $value->setEmail('test@symfonybooks.com');

    $this->_test($value, new User);

    $this
      ->buildViolation($this->getConstraint()->message)
      ->assertRaised();
  }

  public function testEntityNotFound(): void
  {
    $this->_test(new User, null);

    $this->assertNoViolation();
  }

  private function _test(User $value, ?User $returnEntity): void
  {
    $constraint = $this->getConstraint();
    $userRepository = $this->createMock(UserRepository::class);
    $queryBuilder = $this->createMock(QueryBuilder::class);
    $query = $this->createMock(Query::class);

    $this->entityManager
      ->expects(self::once())
      ->method('getRepository')
      ->with(User::class)
      ->willReturn($userRepository);

    $userRepository
      ->expects(self::once())
      ->method('createQueryBuilder')
      ->with('e')
      ->willReturn($queryBuilder);

    $queryBuilder
      ->expects(self::once())
      ->method('andWhere')
      ->with('e.email = :email')
      ->willReturnSelf();

    $queryBuilder
      ->expects(self::once())
      ->method('orWhere')
      ->with('e.newEmail = :email AND e.newEmailExpires > :now')
      ->willReturnSelf();

    $queryBuilder
      ->expects(self::exactly(2))
      ->method('setParameter')
      ->willReturnCallback(function ($name, $parameter) use ($value, $queryBuilder) {
        match ($name) {
          'email' => self::assertSame($value->getEmail(), $parameter),
          'now'   => self::assertInstanceOf(\DateTimeImmutable::class, $parameter),
          default => self::fail("Unexpected parameter: $name"),
        };

        return $queryBuilder;
      });

    $queryBuilder
      ->expects(self::once())
      ->method('setMaxResults')
      ->with(1)
      ->willReturnSelf();

    $queryBuilder
      ->expects(self::once())
      ->method('getQuery')
      ->willReturn($query);

    $query
      ->expects(self::once())
      ->method('getOneOrNullResult')
      ->willReturn($returnEntity);

    $this->validator->validate($value, $constraint);
  }

  private function getConstraint(): UniqueEmail
  {
    return new UniqueEmail();
  }
}
