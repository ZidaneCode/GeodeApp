<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251110210135 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user ADD city VARCHAR(255) DEFAULT NULL, ADD postal_code VARCHAR(5) DEFAULT NULL, ADD numbre_phone VARCHAR(15) DEFAULT NULL, ADD way VARCHAR(255) DEFAULT NULL, ADD birth_daye DATE DEFAULT NULL COMMENT \'(DC2Type:date_immutable)\', ADD is_valide TINYINT(1) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE `user` DROP city, DROP postal_code, DROP numbre_phone, DROP way, DROP birth_daye, DROP is_valide');
    }
}
