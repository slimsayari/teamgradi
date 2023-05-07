<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230506144946 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE acheteur ADD command_ip VARCHAR(255) DEFAULT NULL, ADD command_ip_note VARCHAR(300) DEFAULT NULL, ADD command_ip2015 VARCHAR(255) DEFAULT NULL, ADD command_ip_note2015 VARCHAR(300) DEFAULT NULL, ADD command_ip2016 VARCHAR(255) DEFAULT NULL, ADD command_ip_note2016 VARCHAR(300) DEFAULT NULL, ADD command_ip2017 VARCHAR(255) DEFAULT NULL, ADD command_ip_note2017 VARCHAR(300) DEFAULT NULL, ADD command_ip2018 VARCHAR(255) DEFAULT NULL, ADD command_ip_note2018 VARCHAR(300) DEFAULT NULL, ADD command_ip2019 VARCHAR(255) DEFAULT NULL, ADD command_ip_note2019 VARCHAR(300) DEFAULT NULL, ADD command_ip2020 VARCHAR(255) DEFAULT NULL, ADD command_ip_note2020 VARCHAR(300) DEFAULT NULL, ADD command_ip2021 VARCHAR(255) DEFAULT NULL, ADD command_ip_note2021 VARCHAR(300) NOT NULL, ADD command_ip2022 VARCHAR(255) DEFAULT NULL, ADD command_ip_note2022 VARCHAR(300) DEFAULT NULL, ADD command_ip2023 VARCHAR(255) DEFAULT NULL, ADD command_ip_note2023 VARCHAR(300) DEFAULT NULL, ADD download2322 VARCHAR(350) DEFAULT NULL, ADD download_note2322 VARCHAR(350) DEFAULT NULL, ADD diretcted_by2322 VARCHAR(255) DEFAULT NULL, ADD download2323 VARCHAR(350) DEFAULT NULL, ADD download_note2323 VARCHAR(350) DEFAULT NULL, ADD diretcted_by2323 VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE acheteur DROP command_ip, DROP command_ip_note, DROP command_ip2015, DROP command_ip_note2015, DROP command_ip2016, DROP command_ip_note2016, DROP command_ip2017, DROP command_ip_note2017, DROP command_ip2018, DROP command_ip_note2018, DROP command_ip2019, DROP command_ip_note2019, DROP command_ip2020, DROP command_ip_note2020, DROP command_ip2021, DROP command_ip_note2021, DROP command_ip2022, DROP command_ip_note2022, DROP command_ip2023, DROP command_ip_note2023, DROP download2322, DROP download_note2322, DROP diretcted_by2322, DROP download2323, DROP download_note2323, DROP diretcted_by2323');
    }
}
