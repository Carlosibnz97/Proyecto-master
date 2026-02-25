<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230610173140 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE comentarios (id INT AUTO_INCREMENT NOT NULL, proyecto_destino_id INT DEFAULT NULL, autor_id INT DEFAULT NULL, texto LONGTEXT NOT NULL, fecha DATE NOT NULL, verificado TINYINT(1) NOT NULL, INDEX IDX_F54B3FC09474BDFE (proyecto_destino_id), INDEX IDX_F54B3FC014D45BBE (autor_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE contacto (id INT AUTO_INCREMENT NOT NULL, mensaje VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE donaciones (id INT AUTO_INCREMENT NOT NULL, destino_id INT DEFAULT NULL, donante_id INT DEFAULT NULL, cantidad INT NOT NULL, aceptado TINYINT(1) NOT NULL, INDEX IDX_BA34A102E4360615 (destino_id), INDEX IDX_BA34A102FBA844E7 (donante_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE pago (id INT AUTO_INCREMENT NOT NULL, donacion_id INT DEFAULT NULL, tarjeta INT NOT NULL, UNIQUE INDEX UNIQ_F4DF5F3EEFB885DC (donacion_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE proyectos (id INT AUTO_INCREMENT NOT NULL, creador_id INT NOT NULL, nombre VARCHAR(255) NOT NULL, resumen LONGTEXT NOT NULL, descripcion LONGTEXT NOT NULL, imagen VARCHAR(255) NOT NULL, objetivo INT NOT NULL, recaudado INT DEFAULT NULL, fecha_fin DATE NOT NULL, multimedia VARCHAR(255) DEFAULT NULL, INDEX IDX_A9DC162162F40C3D (creador_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE reset_password_request (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, selector VARCHAR(20) NOT NULL, hashed_token VARCHAR(100) NOT NULL, requested_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', expires_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_7CE748AA76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles LONGTEXT NOT NULL COMMENT \'(DC2Type:json)\', password VARCHAR(255) NOT NULL, is_verified TINYINT(1) NOT NULL, nombre VARCHAR(255) NOT NULL, apellidos VARCHAR(255) NOT NULL, fecha_nacimiento DATE NOT NULL, telefono INT DEFAULT NULL, direccion VARCHAR(255) DEFAULT NULL, codigo_postal INT DEFAULT NULL, provincia VARCHAR(255) DEFAULT NULL, comunidad VARCHAR(255) DEFAULT NULL, UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE comentarios ADD CONSTRAINT FK_F54B3FC09474BDFE FOREIGN KEY (proyecto_destino_id) REFERENCES proyectos (id)');
        $this->addSql('ALTER TABLE comentarios ADD CONSTRAINT FK_F54B3FC014D45BBE FOREIGN KEY (autor_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE donaciones ADD CONSTRAINT FK_BA34A102E4360615 FOREIGN KEY (destino_id) REFERENCES proyectos (id)');
        $this->addSql('ALTER TABLE donaciones ADD CONSTRAINT FK_BA34A102FBA844E7 FOREIGN KEY (donante_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE pago ADD CONSTRAINT FK_F4DF5F3EEFB885DC FOREIGN KEY (donacion_id) REFERENCES donaciones (id)');
        $this->addSql('ALTER TABLE proyectos ADD CONSTRAINT FK_A9DC162162F40C3D FOREIGN KEY (creador_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE reset_password_request ADD CONSTRAINT FK_7CE748AA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE comentarios DROP FOREIGN KEY FK_F54B3FC09474BDFE');
        $this->addSql('ALTER TABLE comentarios DROP FOREIGN KEY FK_F54B3FC014D45BBE');
        $this->addSql('ALTER TABLE donaciones DROP FOREIGN KEY FK_BA34A102E4360615');
        $this->addSql('ALTER TABLE donaciones DROP FOREIGN KEY FK_BA34A102FBA844E7');
        $this->addSql('ALTER TABLE pago DROP FOREIGN KEY FK_F4DF5F3EEFB885DC');
        $this->addSql('ALTER TABLE proyectos DROP FOREIGN KEY FK_A9DC162162F40C3D');
        $this->addSql('ALTER TABLE reset_password_request DROP FOREIGN KEY FK_7CE748AA76ED395');
        $this->addSql('DROP TABLE comentarios');
        $this->addSql('DROP TABLE contacto');
        $this->addSql('DROP TABLE donaciones');
        $this->addSql('DROP TABLE pago');
        $this->addSql('DROP TABLE proyectos');
        $this->addSql('DROP TABLE reset_password_request');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
