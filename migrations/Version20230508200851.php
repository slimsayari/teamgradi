<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230508200851 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE tribune DROP FOREIGN KEY FK_5230D47DB7942F03');
        $this->addSql('DROP INDEX IDX_5230D47DB7942F03 ON tribune');
        $this->addSql('ALTER TABLE tribune DROP cour_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE tribune ADD cour_id INT NOT NULL');
        $this->addSql('ALTER TABLE tribune ADD CONSTRAINT FK_5230D47DB7942F03 FOREIGN KEY (cour_id) REFERENCES cour (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_5230D47DB7942F03 ON tribune (cour_id)');
    }
}
