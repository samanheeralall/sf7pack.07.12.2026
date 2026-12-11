<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261211101320 extends AbstractMigration
{
    public function getDescription(): string
    {
        return <<<'MD'
        Each book can trace WHO added it.
        It is nullable because of existing data.
        New books should always trace WHO added it.
        MD;
    }

    public function up(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            CREATE TEMPORARY TABLE __temp__book AS
            SELECT
                id,
                title,
                isbn,
                summary,
                publication_date,
                available,
                language,
                cover_url
            FROM
                book
        SQL);
        $this->addSql('DROP TABLE book');
        $this->addSql(<<<'SQL'
            CREATE TABLE book (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                title VARCHAR(255) NOT NULL,
                isbn VARCHAR(13) DEFAULT NULL,
                summary CLOB DEFAULT NULL,
                publication_date DATE DEFAULT NULL,
                available BOOLEAN NOT NULL,
                language VARCHAR(2) DEFAULT NULL,
                cover_url VARCHAR(255) DEFAULT NULL,
                added_by_id INTEGER DEFAULT NULL,
                CONSTRAINT FK_CBE5A33155B127A4 FOREIGN KEY (added_by_id) REFERENCES user (id) NOT DEFERRABLE INITIALLY IMMEDIATE
            )
        SQL);
        $this->addSql(<<<'SQL'
            INSERT INTO book (
                id, title, isbn, summary, publication_date,
                available, language, cover_url
            )
            SELECT
                id,
                title,
                isbn,
                summary,
                publication_date,
                available,
                language,
                cover_url
            FROM
                __temp__book
        SQL);
        $this->addSql('DROP TABLE __temp__book');
        $this->addSql('CREATE INDEX IDX_CBE5A33155B127A4 ON book (added_by_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql(<<<'SQL'
            CREATE TEMPORARY TABLE __temp__book AS
            SELECT
                id,
                title,
                isbn,
                summary,
                publication_date,
                available,
                language,
                cover_url
            FROM
                book
        SQL);
        $this->addSql('DROP TABLE book');
        $this->addSql(<<<'SQL'
            CREATE TABLE book (
                id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                title VARCHAR(255) NOT NULL,
                isbn VARCHAR(13) DEFAULT NULL,
                summary CLOB DEFAULT NULL,
                publication_date DATE DEFAULT NULL,
                available BOOLEAN NOT NULL,
                language VARCHAR(2) DEFAULT NULL,
                cover_url VARCHAR(255) DEFAULT NULL
            )
        SQL);
        $this->addSql(<<<'SQL'
            INSERT INTO book (
                id, title, isbn, summary, publication_date,
                available, language, cover_url
            )
            SELECT
                id,
                title,
                isbn,
                summary,
                publication_date,
                available,
                language,
                cover_url
            FROM
                __temp__book
        SQL);
        $this->addSql('DROP TABLE __temp__book');
    }
}
