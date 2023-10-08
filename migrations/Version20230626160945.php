<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230626160945 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE acheteur ADD event_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE acheteur ADD CONSTRAINT FK_304AFF9D71F7E88B FOREIGN KEY (event_id) REFERENCES events (id)');
        $this->addSql('CREATE INDEX IDX_304AFF9D71F7E88B ON acheteur (event_id)');
        $this->addSql('ALTER TABLE attribution CHANGE billet_id billet_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE client ADD event_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE client ADD CONSTRAINT FK_C744045571F7E88B FOREIGN KEY (event_id) REFERENCES events (id)');
        $this->addSql('CREATE INDEX IDX_C744045571F7E88B ON client (event_id)');
        $this->addSql('ALTER TABLE commande ADD event_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE commande ADD CONSTRAINT FK_6EEAA67D71F7E88B FOREIGN KEY (event_id) REFERENCES events (id)');
        $this->addSql('CREATE INDEX IDX_6EEAA67D71F7E88B ON commande (event_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE acheteur DROP FOREIGN KEY FK_304AFF9D71F7E88B');
        $this->addSql('DROP INDEX IDX_304AFF9D71F7E88B ON acheteur');
        $this->addSql('ALTER TABLE acheteur DROP event_id');
        $this->addSql('ALTER TABLE attribution CHANGE billet_id billet_id INT NOT NULL');
        $this->addSql('ALTER TABLE client DROP FOREIGN KEY FK_C744045571F7E88B');
        $this->addSql('DROP INDEX IDX_C744045571F7E88B ON client');
        $this->addSql('ALTER TABLE client DROP event_id');
        $this->addSql('ALTER TABLE commande DROP FOREIGN KEY FK_6EEAA67D71F7E88B');
        $this->addSql('DROP INDEX IDX_6EEAA67D71F7E88B ON commande');
        $this->addSql('ALTER TABLE commande DROP event_id');
    }
}
