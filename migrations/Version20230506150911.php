<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230506150911 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE acheteur CHANGE command_ip_note command_ip_note LONGTEXT DEFAULT NULL, CHANGE command_ip_note2015 command_ip_note2015 LONGTEXT DEFAULT NULL, CHANGE command_ip_note2016 command_ip_note2016 LONGTEXT DEFAULT NULL, CHANGE command_ip_note2017 command_ip_note2017 LONGTEXT DEFAULT NULL, CHANGE command_ip_note2018 command_ip_note2018 LONGTEXT DEFAULT NULL, CHANGE command_ip_note2019 command_ip_note2019 LONGTEXT DEFAULT NULL, CHANGE command_ip_note2020 command_ip_note2020 LONGTEXT DEFAULT NULL, CHANGE command_ip_note2022 command_ip_note2022 LONGTEXT DEFAULT NULL, CHANGE command_ip_note2023 command_ip_note2023 LONGTEXT DEFAULT NULL, CHANGE download2322 download2322 LONGTEXT DEFAULT NULL, CHANGE download_note2322 download_note2322 LONGTEXT DEFAULT NULL, CHANGE download2323 download2323 LONGTEXT DEFAULT NULL, CHANGE download_note2323 download_note2323 LONGTEXT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE acheteur CHANGE command_ip_note command_ip_note VARCHAR(300) DEFAULT NULL, CHANGE command_ip_note2015 command_ip_note2015 VARCHAR(300) DEFAULT NULL, CHANGE command_ip_note2016 command_ip_note2016 VARCHAR(300) DEFAULT NULL, CHANGE command_ip_note2017 command_ip_note2017 VARCHAR(300) DEFAULT NULL, CHANGE command_ip_note2018 command_ip_note2018 VARCHAR(300) DEFAULT NULL, CHANGE command_ip_note2019 command_ip_note2019 VARCHAR(300) DEFAULT NULL, CHANGE command_ip_note2020 command_ip_note2020 VARCHAR(300) DEFAULT NULL, CHANGE command_ip_note2022 command_ip_note2022 VARCHAR(300) DEFAULT NULL, CHANGE command_ip_note2023 command_ip_note2023 VARCHAR(300) DEFAULT NULL, CHANGE download2322 download2322 VARCHAR(350) DEFAULT NULL, CHANGE download_note2322 download_note2322 VARCHAR(350) DEFAULT NULL, CHANGE download2323 download2323 VARCHAR(350) DEFAULT NULL, CHANGE download_note2323 download_note2323 VARCHAR(350) DEFAULT NULL');
    }
}
