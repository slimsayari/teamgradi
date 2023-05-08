<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230508113232 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE acheteur CHANGE command_ip command_ip LONGTEXT DEFAULT NULL, CHANGE command_ip2015 command_ip2015 LONGTEXT DEFAULT NULL, CHANGE command_ip2016 command_ip2016 LONGTEXT DEFAULT NULL, CHANGE command_ip2017 command_ip2017 LONGTEXT DEFAULT NULL, CHANGE command_ip2018 command_ip2018 LONGTEXT DEFAULT NULL, CHANGE command_ip2019 command_ip2019 LONGTEXT DEFAULT NULL, CHANGE command_ip2020 command_ip2020 LONGTEXT DEFAULT NULL, CHANGE command_ip2021 command_ip2021 LONGTEXT DEFAULT NULL, CHANGE command_ip_note2021 command_ip_note2021 LONGTEXT DEFAULT NULL, CHANGE command_ip2022 command_ip2022 LONGTEXT DEFAULT NULL, CHANGE command_ip2023 command_ip2023 LONGTEXT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE acheteur CHANGE command_ip command_ip VARCHAR(255) DEFAULT NULL, CHANGE command_ip2015 command_ip2015 VARCHAR(255) DEFAULT NULL, CHANGE command_ip2016 command_ip2016 TEXT DEFAULT NULL, CHANGE command_ip2017 command_ip2017 VARCHAR(255) DEFAULT NULL, CHANGE command_ip2018 command_ip2018 VARCHAR(255) DEFAULT NULL, CHANGE command_ip2019 command_ip2019 VARCHAR(255) DEFAULT NULL, CHANGE command_ip2020 command_ip2020 VARCHAR(255) DEFAULT NULL, CHANGE command_ip2021 command_ip2021 VARCHAR(255) DEFAULT NULL, CHANGE command_ip_note2021 command_ip_note2021 VARCHAR(350) DEFAULT NULL, CHANGE command_ip2022 command_ip2022 VARCHAR(255) DEFAULT NULL, CHANGE command_ip2023 command_ip2023 VARCHAR(255) DEFAULT NULL');
    }
}
