<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261214183716 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE formation (id INT AUTO_INCREMENT NOT NULL, code_formation VARCHAR(15) NOT NULL, nom_formation VARCHAR(100) NOT NULL, description_formation LONGTEXT NOT NULL, niveau_formation VARCHAR(20) NOT NULL, date_debut_f DATE NOT NULL, date_fin_f DATE NOT NULL, frais_formation NUMERIC(10, 2) NOT NULL, type_formation VARCHAR(50) NOT NULL, duree_formation VARCHAR(100) NOT NULL, domaine_formation VARCHAR(100) NOT NULL, capacite_max_f INT NOT NULL, lieu_formation VARCHAR(255) NOT NULL, image_formation VARCHAR(255) NOT NULL, mode_paiement JSON NOT NULL, status_formation JSON NOT NULL, created_at DATETIME NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE formation');
    }
}
