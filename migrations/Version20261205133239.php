<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261205133239 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE users (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, prenom VARCHAR(255) DEFAULT NULL, date_naiss DATETIME NOT NULL, lieu_naiss VARCHAR(100) NOT NULL, ville_nais VARCHAR(50) NOT NULL, cinusers VARCHAR(15) DEFAULT NULL, lieu_cin VARCHAR(150) NOT NULL, date_cin DATETIME NOT NULL, date_delivrance_cin DATETIME NOT NULL, adresse_user VARCHAR(50) NOT NULL, ville_user VARCHAR(100) NOT NULL, district_user VARCHAR(100) NOT NULL, arondisement_user VARCHAR(50) NOT NULL, profession_user VARCHAR(25) NOT NULL, pere_user VARCHAR(150) NOT NULL, mere_user VARCHAR(150) NOT NULL, duplicate_cin TINYINT NOT NULL, date_duplicate DATETIME NOT NULL, lieu_duplicate_cin VARCHAR(100) NOT NULL, photo_user VARCHAR(255) NOT NULL, updated_at DATETIME DEFAULT NULL, email_user VARCHAR(255) NOT NULL, contact_user VARCHAR(255) NOT NULL, motpasse VARCHAR(255) NOT NULL, roles VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE users');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
