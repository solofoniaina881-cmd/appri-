<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261211100941 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE services (id INT AUTO_INCREMENT NOT NULL, nom_service VARCHAR(100) NOT NULL, type_service VARCHAR(50) NOT NULL, description_service LONGTEXT NOT NULL, prix_service NUMERIC(10, 2) NOT NULL, image_service VARCHAR(255) NOT NULL, disponibilite_service TINYINT NOT NULL, status_service VARCHAR(25) NOT NULL, user_id INT DEFAULT NULL, INDEX IDX_7332E169A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE services ADD CONSTRAINT FK_7332E169A76ED395 FOREIGN KEY (user_id) REFERENCES users (id)');
        $this->addSql('ALTER TABLE users CHANGE lieu_cin lieu_cin VARCHAR(150) NOT NULL, CHANGE date_cin date_cin DATETIME NOT NULL, CHANGE date_delivrance_cin date_delivrance_cin DATETIME NOT NULL, CHANGE adresse_user adresse_user VARCHAR(50) NOT NULL, CHANGE ville_user ville_user VARCHAR(100) NOT NULL, CHANGE district_user district_user VARCHAR(100) NOT NULL, CHANGE arondisement_user arondisement_user VARCHAR(50) NOT NULL, CHANGE profession_user profession_user VARCHAR(25) NOT NULL, CHANGE pere_user pere_user VARCHAR(150) NOT NULL, CHANGE mere_user mere_user VARCHAR(150) NOT NULL, CHANGE duplicate_cin duplicate_cin TINYINT NOT NULL, CHANGE date_duplicate date_duplicate DATETIME NOT NULL, CHANGE lieu_duplicate_cin lieu_duplicate_cin VARCHAR(100) NOT NULL, CHANGE contact_user contact_user VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE services DROP FOREIGN KEY FK_7332E169A76ED395');
        $this->addSql('DROP TABLE services');
        $this->addSql('ALTER TABLE users CHANGE lieu_cin lieu_cin VARCHAR(150) DEFAULT NULL, CHANGE date_cin date_cin DATETIME DEFAULT NULL, CHANGE date_delivrance_cin date_delivrance_cin DATETIME DEFAULT NULL, CHANGE adresse_user adresse_user VARCHAR(50) DEFAULT NULL, CHANGE ville_user ville_user VARCHAR(100) DEFAULT NULL, CHANGE district_user district_user VARCHAR(100) DEFAULT NULL, CHANGE arondisement_user arondisement_user VARCHAR(50) DEFAULT NULL, CHANGE profession_user profession_user VARCHAR(25) DEFAULT NULL, CHANGE pere_user pere_user VARCHAR(150) DEFAULT NULL, CHANGE mere_user mere_user VARCHAR(150) DEFAULT NULL, CHANGE duplicate_cin duplicate_cin TINYINT DEFAULT NULL, CHANGE date_duplicate date_duplicate DATETIME DEFAULT NULL, CHANGE lieu_duplicate_cin lieu_duplicate_cin VARCHAR(100) DEFAULT NULL, CHANGE contact_user contact_user VARCHAR(255) DEFAULT NULL');
    }
}
