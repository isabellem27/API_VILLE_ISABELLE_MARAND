<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251031091655 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, nom VARCHAR(255) NOT NULL, ville VARCHAR(255) NOT NULL, code_postal VARCHAR(10) NOT NULL, creation_date DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE villes_france (id INT AUTO_INCREMENT NOT NULL, departement VARCHAR(3) DEFAULT NULL, slug VARCHAR(255) DEFAULT NULL, nom VARCHAR(45) DEFAULT NULL, nom_simple VARCHAR(45) DEFAULT NULL, nom_reel VARCHAR(45) DEFAULT NULL, nom_soundex VARCHAR(20) DEFAULT NULL, nom_metaphone VARCHAR(22) DEFAULT NULL, code_postal VARCHAR(255) DEFAULT NULL, commune VARCHAR(3) DEFAULT NULL, code_commune VARCHAR(5) NOT NULL, arrondissement INT DEFAULT NULL, canton VARCHAR(4) DEFAULT NULL, amdi INT DEFAULT NULL, population2010 INT DEFAULT NULL, population1999 INT DEFAULT NULL, population2012 INT DEFAULT NULL, densite2010 INT DEFAULT NULL, surface DOUBLE PRECISION DEFAULT NULL, longitude_deg DOUBLE PRECISION DEFAULT NULL, latitude_deg DOUBLE PRECISION DEFAULT NULL, longitude_grd VARCHAR(9) DEFAULT NULL, latitude_grd VARCHAR(8) DEFAULT NULL, longitude_dms VARCHAR(9) DEFAULT NULL, latitude_dms VARCHAR(8) DEFAULT NULL, zmin INT DEFAULT NULL, zmax INT DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('DROP TABLE villesfrance');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE villesfrance (id INT UNSIGNED AUTO_INCREMENT NOT NULL, departement VARCHAR(3) CHARACTER SET utf8mb3 DEFAULT NULL COLLATE `utf8mb3_general_ci`, slug VARCHAR(255) CHARACTER SET utf8mb3 DEFAULT NULL COLLATE `utf8mb3_general_ci`, nom VARCHAR(45) CHARACTER SET utf8mb3 DEFAULT NULL COLLATE `utf8mb3_general_ci`, nomSimple VARCHAR(45) CHARACTER SET utf8mb3 DEFAULT NULL COLLATE `utf8mb3_general_ci`, nomReel VARCHAR(45) CHARACTER SET utf8mb3 DEFAULT NULL COLLATE `utf8mb3_general_ci`, nomSoundex VARCHAR(20) CHARACTER SET utf8mb3 DEFAULT NULL COLLATE `utf8mb3_general_ci`, nomMetaphone VARCHAR(22) CHARACTER SET utf8mb3 DEFAULT NULL COLLATE `utf8mb3_general_ci`, codePostal VARCHAR(255) CHARACTER SET utf8mb3 DEFAULT NULL COLLATE `utf8mb3_general_ci`, commune VARCHAR(3) CHARACTER SET utf8mb3 DEFAULT NULL COLLATE `utf8mb3_general_ci`, codeCommune VARCHAR(5) CHARACTER SET utf8mb3 NOT NULL COLLATE `utf8mb3_general_ci`, arrondissement SMALLINT UNSIGNED DEFAULT NULL, canton VARCHAR(4) CHARACTER SET utf8mb3 DEFAULT NULL COLLATE `utf8mb3_general_ci`, amdi SMALLINT UNSIGNED DEFAULT NULL, population2010 INT UNSIGNED DEFAULT NULL, population1999 INT UNSIGNED DEFAULT NULL, population2012 INT UNSIGNED DEFAULT NULL COMMENT \'approximatif\', densite2010 INT DEFAULT NULL, surface DOUBLE PRECISION DEFAULT NULL, longitudeDeg DOUBLE PRECISION DEFAULT NULL, latitudeDeg DOUBLE PRECISION DEFAULT NULL, longitudeGrd VARCHAR(9) CHARACTER SET utf8mb3 DEFAULT NULL COLLATE `utf8mb3_general_ci`, latitudeGrd VARCHAR(8) CHARACTER SET utf8mb3 DEFAULT NULL COLLATE `utf8mb3_general_ci`, longitudeDms VARCHAR(9) CHARACTER SET utf8mb3 DEFAULT NULL COLLATE `utf8mb3_general_ci`, latitudeDms VARCHAR(8) CHARACTER SET utf8mb3 DEFAULT NULL COLLATE `utf8mb3_general_ci`, zmin INT DEFAULT NULL, zmax INT DEFAULT NULL, INDEX ville_code_commune (codeCommune), UNIQUE INDEX ville_code_commune_2 (codeCommune), INDEX ville_code_postal (codePostal), INDEX ville_departement (departement), INDEX ville_longitude_latitude_deg (longitudeDeg, latitudeDeg), INDEX ville_nom (nom), INDEX ville_nom_metaphone (nomMetaphone), INDEX ville_nom_reel (nomReel), INDEX ville_nom_simple (nomSimple), INDEX ville_nom_soundex (nomSoundex), INDEX ville_population_2010 (population2010), UNIQUE INDEX ville_slug (slug), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb3 COLLATE `utf8mb3_general_ci` ENGINE = MyISAM COMMENT = \'\' ');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE villes_france');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
