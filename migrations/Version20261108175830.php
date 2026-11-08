<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261108175830 extends AbstractMigration
{
  public function up(Schema $schema): void
  {
    $this->addSql('DROP SEQUENCE user_id_seq CASCADE');
    $this->addSql('DROP INDEX UNIQ_IDENTIFIER_NAME');
    $this->addSql('DROP INDEX UNIQ_IDENTIFIER_EMAIL');
    $this->addSql('DROP INDEX UNIQ_IDENTIFIER_NEW_EMAIL');
    $this->addSql('CREATE SEQUENCE users_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
    $this->addSql('CREATE TABLE users (id INT NOT NULL, name VARCHAR(60) NOT NULL, email VARCHAR(100) NOT NULL, password VARCHAR(255) NOT NULL, role VARCHAR(60) NOT NULL, email_verified BOOLEAN NOT NULL, photo VARCHAR(60) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, password_changed_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, new_email VARCHAR(100) DEFAULT NULL, new_email_expires TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
    $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_NAME ON users (name)');
    $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL ON users (email)');
    $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_NEW_EMAIL ON users (new_email)');
    $this->addSql('DROP TABLE "user"');
    $this->addSql('DROP INDEX idx_75ea56e016ba31db');
    $this->addSql('DROP INDEX idx_75ea56e0e3bd61ce');
    $this->addSql('DROP INDEX idx_75ea56e0fb7336f0');
    $this->addSql('CREATE INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 ON messenger_messages (queue_name, available_at, delivered_at, id)');
    $this->addSql('ALTER TABLE rememberme_token ALTER class SET DEFAULT \'\'');
  }

  public function down(Schema $schema): void
  {
    $this->addSql('DROP SEQUENCE users_id_seq CASCADE');
    $this->addSql('DROP INDEX UNIQ_IDENTIFIER_NAME');
    $this->addSql('DROP INDEX UNIQ_IDENTIFIER_EMAIL');
    $this->addSql('DROP INDEX UNIQ_IDENTIFIER_NEW_EMAIL');
    $this->addSql('CREATE SEQUENCE user_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
    $this->addSql('CREATE TABLE "user" (id INT NOT NULL, email VARCHAR(100) NOT NULL, password VARCHAR(255) NOT NULL, name VARCHAR(60) NOT NULL, email_verified BOOLEAN NOT NULL, photo VARCHAR(60) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, password_changed_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, new_email VARCHAR(100) DEFAULT NULL, role VARCHAR(60) NOT NULL, new_email_expires TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
    $this->addSql('CREATE UNIQUE INDEX uniq_identifier_email ON "user" (email)');
    $this->addSql('CREATE UNIQUE INDEX uniq_identifier_new_email ON "user" (new_email)');
    $this->addSql('CREATE UNIQUE INDEX uniq_identifier_name ON "user" (name)');
    $this->addSql('DROP TABLE users');
    $this->addSql('DROP INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750');
    $this->addSql('CREATE INDEX idx_75ea56e016ba31db ON messenger_messages (delivered_at)');
    $this->addSql('CREATE INDEX idx_75ea56e0e3bd61ce ON messenger_messages (available_at)');
    $this->addSql('CREATE INDEX idx_75ea56e0fb7336f0 ON messenger_messages (queue_name)');
    $this->addSql('ALTER TABLE rememberme_token ALTER class DROP DEFAULT');
  }
}
