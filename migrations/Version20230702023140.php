<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230702023140 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE acheteur ADD broker_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE acheteur ADD CONSTRAINT FK_304AFF9D6CC064FC FOREIGN KEY (broker_id) REFERENCES broker (id)');
        $this->addSql('CREATE INDEX IDX_304AFF9D6CC064FC ON acheteur (broker_id)');
        $this->addSql('ALTER TABLE broker ADD event_id INT DEFAULT NULL, CHANGE billet_id billet_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE broker ADD CONSTRAINT FK_F6AAF03B71F7E88B FOREIGN KEY (event_id) REFERENCES events (id)');
        $this->addSql('CREATE INDEX IDX_F6AAF03B71F7E88B ON broker (event_id)');
        $this->addSql('ALTER TABLE category ADD event_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE category ADD CONSTRAINT FK_64C19C171F7E88B FOREIGN KEY (event_id) REFERENCES events (id)');
        $this->addSql('CREATE INDEX IDX_64C19C171F7E88B ON category (event_id)');
        $this->addSql('ALTER TABLE couleur ADD event_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE couleur ADD CONSTRAINT FK_3C0D87E571F7E88B FOREIGN KEY (event_id) REFERENCES events (id)');
        $this->addSql('CREATE INDEX IDX_3C0D87E571F7E88B ON couleur (event_id)');
        $this->addSql('ALTER TABLE cour ADD event_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE cour ADD CONSTRAINT FK_A71F964F71F7E88B FOREIGN KEY (event_id) REFERENCES events (id)');
        $this->addSql('CREATE INDEX IDX_A71F964F71F7E88B ON cour (event_id)');
        $this->addSql('ALTER TABLE etat ADD event_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE etat ADD CONSTRAINT FK_55CAF76271F7E88B FOREIGN KEY (event_id) REFERENCES events (id)');
        $this->addSql('CREATE INDEX IDX_55CAF76271F7E88B ON etat (event_id)');
        $this->addSql('ALTER TABLE mode_paiement ADD event_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE mode_paiement ADD CONSTRAINT FK_B2BB0E8571F7E88B FOREIGN KEY (event_id) REFERENCES events (id)');
        $this->addSql('CREATE INDEX IDX_B2BB0E8571F7E88B ON mode_paiement (event_id)');
        $this->addSql('ALTER TABLE paiement ADD event_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE paiement ADD CONSTRAINT FK_B1DC7A1E71F7E88B FOREIGN KEY (event_id) REFERENCES events (id)');
        $this->addSql('CREATE INDEX IDX_B1DC7A1E71F7E88B ON paiement (event_id)');
        $this->addSql('ALTER TABLE qualite ADD event_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE qualite ADD CONSTRAINT FK_68B3575F71F7E88B FOREIGN KEY (event_id) REFERENCES events (id)');
        $this->addSql('CREATE INDEX IDX_68B3575F71F7E88B ON qualite (event_id)');
        $this->addSql('ALTER TABLE region ADD event_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE region ADD CONSTRAINT FK_F62F17671F7E88B FOREIGN KEY (event_id) REFERENCES events (id)');
        $this->addSql('CREATE INDEX IDX_F62F17671F7E88B ON region (event_id)');
        $this->addSql('ALTER TABLE spectateur ADD event_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE spectateur ADD CONSTRAINT FK_5EE1DF1671F7E88B FOREIGN KEY (event_id) REFERENCES events (id)');
        $this->addSql('CREATE INDEX IDX_5EE1DF1671F7E88B ON spectateur (event_id)');
        $this->addSql('ALTER TABLE sport ADD event_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE sport ADD CONSTRAINT FK_1A85EFD271F7E88B FOREIGN KEY (event_id) REFERENCES events (id)');
        $this->addSql('CREATE INDEX IDX_1A85EFD271F7E88B ON sport (event_id)');
        $this->addSql('ALTER TABLE statut ADD event_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE statut ADD CONSTRAINT FK_E564F0BF71F7E88B FOREIGN KEY (event_id) REFERENCES events (id)');
        $this->addSql('CREATE INDEX IDX_E564F0BF71F7E88B ON statut (event_id)');
        $this->addSql('ALTER TABLE tribune ADD event_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE tribune ADD CONSTRAINT FK_5230D47D71F7E88B FOREIGN KEY (event_id) REFERENCES events (id)');
        $this->addSql('CREATE INDEX IDX_5230D47D71F7E88B ON tribune (event_id)');
        $this->addSql('ALTER TABLE type_prepaye ADD event_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE type_prepaye ADD CONSTRAINT FK_AF1262B471F7E88B FOREIGN KEY (event_id) REFERENCES events (id)');
        $this->addSql('CREATE INDEX IDX_AF1262B471F7E88B ON type_prepaye (event_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE acheteur DROP FOREIGN KEY FK_304AFF9D6CC064FC');
        $this->addSql('DROP INDEX IDX_304AFF9D6CC064FC ON acheteur');
        $this->addSql('ALTER TABLE acheteur DROP broker_id');
        $this->addSql('ALTER TABLE broker DROP FOREIGN KEY FK_F6AAF03B71F7E88B');
        $this->addSql('DROP INDEX IDX_F6AAF03B71F7E88B ON broker');
        $this->addSql('ALTER TABLE broker DROP event_id, CHANGE billet_id billet_id INT NOT NULL');
        $this->addSql('ALTER TABLE category DROP FOREIGN KEY FK_64C19C171F7E88B');
        $this->addSql('DROP INDEX IDX_64C19C171F7E88B ON category');
        $this->addSql('ALTER TABLE category DROP event_id');
        $this->addSql('ALTER TABLE couleur DROP FOREIGN KEY FK_3C0D87E571F7E88B');
        $this->addSql('DROP INDEX IDX_3C0D87E571F7E88B ON couleur');
        $this->addSql('ALTER TABLE couleur DROP event_id');
        $this->addSql('ALTER TABLE cour DROP FOREIGN KEY FK_A71F964F71F7E88B');
        $this->addSql('DROP INDEX IDX_A71F964F71F7E88B ON cour');
        $this->addSql('ALTER TABLE cour DROP event_id');
        $this->addSql('ALTER TABLE etat DROP FOREIGN KEY FK_55CAF76271F7E88B');
        $this->addSql('DROP INDEX IDX_55CAF76271F7E88B ON etat');
        $this->addSql('ALTER TABLE etat DROP event_id');
        $this->addSql('ALTER TABLE mode_paiement DROP FOREIGN KEY FK_B2BB0E8571F7E88B');
        $this->addSql('DROP INDEX IDX_B2BB0E8571F7E88B ON mode_paiement');
        $this->addSql('ALTER TABLE mode_paiement DROP event_id');
        $this->addSql('ALTER TABLE paiement DROP FOREIGN KEY FK_B1DC7A1E71F7E88B');
        $this->addSql('DROP INDEX IDX_B1DC7A1E71F7E88B ON paiement');
        $this->addSql('ALTER TABLE paiement DROP event_id');
        $this->addSql('ALTER TABLE qualite DROP FOREIGN KEY FK_68B3575F71F7E88B');
        $this->addSql('DROP INDEX IDX_68B3575F71F7E88B ON qualite');
        $this->addSql('ALTER TABLE qualite DROP event_id');
        $this->addSql('ALTER TABLE region DROP FOREIGN KEY FK_F62F17671F7E88B');
        $this->addSql('DROP INDEX IDX_F62F17671F7E88B ON region');
        $this->addSql('ALTER TABLE region DROP event_id');
        $this->addSql('ALTER TABLE spectateur DROP FOREIGN KEY FK_5EE1DF1671F7E88B');
        $this->addSql('DROP INDEX IDX_5EE1DF1671F7E88B ON spectateur');
        $this->addSql('ALTER TABLE spectateur DROP event_id');
        $this->addSql('ALTER TABLE sport DROP FOREIGN KEY FK_1A85EFD271F7E88B');
        $this->addSql('DROP INDEX IDX_1A85EFD271F7E88B ON sport');
        $this->addSql('ALTER TABLE sport DROP event_id');
        $this->addSql('ALTER TABLE statut DROP FOREIGN KEY FK_E564F0BF71F7E88B');
        $this->addSql('DROP INDEX IDX_E564F0BF71F7E88B ON statut');
        $this->addSql('ALTER TABLE statut DROP event_id');
        $this->addSql('ALTER TABLE tribune DROP FOREIGN KEY FK_5230D47D71F7E88B');
        $this->addSql('DROP INDEX IDX_5230D47D71F7E88B ON tribune');
        $this->addSql('ALTER TABLE tribune DROP event_id');
        $this->addSql('ALTER TABLE type_prepaye DROP FOREIGN KEY FK_AF1262B471F7E88B');
        $this->addSql('DROP INDEX IDX_AF1262B471F7E88B ON type_prepaye');
        $this->addSql('ALTER TABLE type_prepaye DROP event_id');
    }
}
