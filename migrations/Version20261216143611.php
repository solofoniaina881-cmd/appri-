<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261216143611 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE inscription (id INT AUTO_INCREMENT NOT NULL, nom_participant VARCHAR(100) NOT NULL, prenom_participant VARCHAR(100) NOT NULL, email_participant VARCHAR(255) NOT NULL, telephon_participant VARCHAR(15) NOT NULL, date_inscription DATE NOT NULL, status_inscription VARCHAR(50) NOT NULL, frais_formation NUMERIC(10, 2) NOT NULL, motant_payer NUMERIC(10, 2) NOT NULL, reste_payer NUMERIC(10, 2) NOT NULL, mode_paiement VARCHAR(50) NOT NULL, reference_paiement VARCHAR(20) NOT NULL, status_paiement VARCHAR(50) NOT NULL, observation LONGTEXT NOT NULL, formation_id INT DEFAULT NULL, INDEX IDX_5E90F6D65200282E (formation_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE inscription ADD CONSTRAINT FK_5E90F6D65200282E FOREIGN KEY (formation_id) REFERENCES formation (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE formation ADD updated_at DATETIME DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE inscription DROP FOREIGN KEY FK_5E90F6D65200282E');
        $this->addSql('DROP TABLE inscription');
        $this->addSql('ALTER TABLE formation DROP updated_at');
    }
}
