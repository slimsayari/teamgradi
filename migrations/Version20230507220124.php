<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230507220124 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE serie_billet ADD session_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE serie_billet ADD CONSTRAINT FK_E8A9119F613FECDF FOREIGN KEY (session_id) REFERENCES session (id)');
        $this->addSql('CREATE INDEX IDX_E8A9119F613FECDF ON serie_billet (session_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE serie_billet DROP FOREIGN KEY FK_E8A9119F613FECDF');
        $this->addSql('DROP INDEX IDX_E8A9119F613FECDF ON serie_billet');
        $this->addSql('ALTER TABLE serie_billet DROP session_id');
    }
}
