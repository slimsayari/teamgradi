<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230516172613 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE acheteur ADD note_cb VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE billet ADD CONSTRAINT FK_1F034AF6B7942F03 FOREIGN KEY (cour_id) REFERENCES cour (id)');
        $this->addSql('ALTER TABLE billet ADD CONSTRAINT FK_1F034AF66CDD0249 FOREIGN KEY (serie_billet_id) REFERENCES serie_billet (id)');
        $this->addSql('ALTER TABLE billet ADD CONSTRAINT FK_1F034AF612469DE2 FOREIGN KEY (category_id) REFERENCES category (id)');
        $this->addSql('ALTER TABLE billet ADD CONSTRAINT FK_1F034AF696A7BB5F FOREIGN KEY (acheteur_id) REFERENCES acheteur (id)');
        $this->addSql('ALTER TABLE billet ADD CONSTRAINT FK_1F034AF6F9E50ED6 FOREIGN KEY (tribune_id) REFERENCES tribune (id)');
        $this->addSql('ALTER TABLE billet ADD CONSTRAINT FK_1F034AF6613FECDF FOREIGN KEY (session_id) REFERENCES session (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE acheteur DROP note_cb');
        $this->addSql('ALTER TABLE billet DROP FOREIGN KEY FK_1F034AF6B7942F03');
        $this->addSql('ALTER TABLE billet DROP FOREIGN KEY FK_1F034AF66CDD0249');
        $this->addSql('ALTER TABLE billet DROP FOREIGN KEY FK_1F034AF612469DE2');
        $this->addSql('ALTER TABLE billet DROP FOREIGN KEY FK_1F034AF696A7BB5F');
        $this->addSql('ALTER TABLE billet DROP FOREIGN KEY FK_1F034AF6F9E50ED6');
        $this->addSql('ALTER TABLE billet DROP FOREIGN KEY FK_1F034AF6613FECDF');
    }
}
