<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230507211456 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE session ADD code_session VARCHAR(255) DEFAULT NULL, ADD designation_session VARCHAR(255) DEFAULT NULL, ADD type_session VARCHAR(255) DEFAULT NULL, ADD first DOUBLE PRECISION DEFAULT NULL, ADD cat_a DOUBLE PRECISION DEFAULT NULL, ADD cat_b DOUBLE PRECISION DEFAULT NULL, ADD cat_c DOUBLE PRECISION DEFAULT NULL, ADD cat_d DOUBLE PRECISION DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE session DROP code_session, DROP designation_session, DROP type_session, DROP first, DROP cat_a, DROP cat_b, DROP cat_c, DROP cat_d');
    }
}
