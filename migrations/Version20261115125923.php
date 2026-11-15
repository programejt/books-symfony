<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261115125923 extends AbstractMigration
{
  public function up(Schema $schema): void
  {
    $this->addSql('DROP INDEX uniq_identifier_new_email');
  }

  public function down(Schema $schema): void
  {
    $this->addSql('CREATE UNIQUE INDEX uniq_identifier_new_email ON users (new_email)');
  }
}
