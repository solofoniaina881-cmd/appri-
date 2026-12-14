<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261213105958 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE offre (id INT AUTO_INCREMENT NOT NULL, nom_offre VARCHAR(100) NOT NULL, detail_offre LONGTEXT NOT NULL, date_debut DATE NOT NULL, date_fin DATE NOT NULL, duree_offre VARCHAR(20) NOT NULL, capacite_max INT NOT NULL, places_disponibles INT NOT NULL, status_ofrre VARCHAR(20) NOT NULL, destination_offre VARCHAR(255) NOT NULL, service_id INT DEFAULT NULL, INDEX IDX_AF86866FED5CA9E6 (service_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE offre ADD CONSTRAINT FK_AF86866FED5CA9E6 FOREIGN KEY (service_id) REFERENCES services (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE offre DROP FOREIGN KEY FK_AF86866FED5CA9E6');
        $this->addSql('DROP TABLE offre');
    }
}
