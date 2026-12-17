<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261217062352 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE inscription DROP updated_at, CHANGE nom_participant nom_participant VARCHAR(100) NOT NULL, CHANGE prenom_participant prenom_participant VARCHAR(100) NOT NULL, CHANGE email_participant email_participant VARCHAR(255) NOT NULL, CHANGE telephon_participant telephon_participant VARCHAR(15) NOT NULL, CHANGE mode_paiement mode_paiement VARCHAR(50) NOT NULL, CHANGE reference_paiement reference_paiement VARCHAR(20) NOT NULL, CHANGE observation observation LONGTEXT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE inscription ADD updated_at DATETIME DEFAULT NULL, CHANGE nom_participant nom_participant VARCHAR(150) NOT NULL, CHANGE prenom_participant prenom_participant VARCHAR(150) NOT NULL, CHANGE email_participant email_participant VARCHAR(180) NOT NULL, CHANGE telephon_participant telephon_participant VARCHAR(30) NOT NULL, CHANGE mode_paiement mode_paiement VARCHAR(50) DEFAULT NULL, CHANGE reference_paiement reference_paiement VARCHAR(100) DEFAULT NULL, CHANGE observation observation LONGTEXT DEFAULT NULL');
    }
}
