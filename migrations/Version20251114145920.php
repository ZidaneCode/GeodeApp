<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251114145920 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE competence ADD is_public TINYINT(1) NOT NULL, ADD is_visible_in_cv TINYINT(1) NOT NULL');
        $this->addSql('ALTER TABLE experience ADD is_visible_in_cv TINYINT(1) NOT NULL, ADD is_public TINYINT(1) NOT NULL');
        $this->addSql('ALTER TABLE formation ADD is_visible_in_cv TINYINT(1) NOT NULL');
        $this->addSql('ALTER TABLE project ADD is_visible_in_cv TINYINT(1) NOT NULL, ADD is_public TINYINT(1) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE competence DROP is_public, DROP is_visible_in_cv');
        $this->addSql('ALTER TABLE experience DROP is_visible_in_cv, DROP is_public');
        $this->addSql('ALTER TABLE formation DROP is_visible_in_cv');
        $this->addSql('ALTER TABLE project DROP is_visible_in_cv, DROP is_public');
    }
}
