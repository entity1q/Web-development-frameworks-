<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261215120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create museum tables: halls, exhibitions, exhibits, visitors, tickets';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE halls (
            id INT AUTO_INCREMENT NOT NULL,
            name VARCHAR(255) NOT NULL,
            floor INT NOT NULL,
            capacity INT NOT NULL,
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('CREATE TABLE exhibitions (
            id INT AUTO_INCREMENT NOT NULL,
            hall_id INT NOT NULL,
            title VARCHAR(255) NOT NULL,
            description LONGTEXT DEFAULT NULL,
            start_date DATE NOT NULL,
            end_date DATE NOT NULL,
            INDEX IDX_EXHIBITIONS_HALL (hall_id),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('CREATE TABLE exhibits (
            id INT AUTO_INCREMENT NOT NULL,
            exhibition_id INT NOT NULL,
            name VARCHAR(255) NOT NULL,
            era VARCHAR(100) NOT NULL,
            author VARCHAR(255) DEFAULT NULL,
            INDEX IDX_EXHIBITS_EXHIBITION (exhibition_id),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('CREATE TABLE visitors (
            id INT AUTO_INCREMENT NOT NULL,
            full_name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            phone VARCHAR(50) DEFAULT NULL,
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('CREATE TABLE tickets (
            id INT AUTO_INCREMENT NOT NULL,
            visitor_id INT NOT NULL,
            exhibition_id INT NOT NULL,
            price NUMERIC(10, 2) NOT NULL,
            visit_date DATE NOT NULL,
            status VARCHAR(50) NOT NULL,
            INDEX IDX_TICKETS_VISITOR (visitor_id),
            INDEX IDX_TICKETS_EXHIBITION (exhibition_id),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        $this->addSql('ALTER TABLE exhibitions ADD CONSTRAINT FK_EXHIBITIONS_HALL FOREIGN KEY (hall_id) REFERENCES halls (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE exhibits ADD CONSTRAINT FK_EXHIBITS_EXHIBITION FOREIGN KEY (exhibition_id) REFERENCES exhibitions (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE tickets ADD CONSTRAINT FK_TICKETS_VISITOR FOREIGN KEY (visitor_id) REFERENCES visitors (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE tickets ADD CONSTRAINT FK_TICKETS_EXHIBITION FOREIGN KEY (exhibition_id) REFERENCES exhibitions (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE tickets DROP FOREIGN KEY FK_TICKETS_VISITOR');
        $this->addSql('ALTER TABLE tickets DROP FOREIGN KEY FK_TICKETS_EXHIBITION');
        $this->addSql('ALTER TABLE exhibits DROP FOREIGN KEY FK_EXHIBITS_EXHIBITION');
        $this->addSql('ALTER TABLE exhibitions DROP FOREIGN KEY FK_EXHIBITIONS_HALL');
        $this->addSql('DROP TABLE tickets');
        $this->addSql('DROP TABLE visitors');
        $this->addSql('DROP TABLE exhibits');
        $this->addSql('DROP TABLE exhibitions');
        $this->addSql('DROP TABLE halls');
    }
}

