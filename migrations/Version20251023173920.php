<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251023173920 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE animal_chahd ADD ferme_chahd_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE animal_chahd ADD CONSTRAINT FK_693F1961DEFF680D FOREIGN KEY (ferme_chahd_id) REFERENCES ferme_chahd (id)');
        $this->addSql('CREATE INDEX IDX_693F1961DEFF680D ON animal_chahd (ferme_chahd_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE animal_chahd DROP FOREIGN KEY FK_693F1961DEFF680D');
        $this->addSql('DROP INDEX IDX_693F1961DEFF680D ON animal_chahd');
        $this->addSql('ALTER TABLE animal_chahd DROP ferme_chahd_id');
    }
}
