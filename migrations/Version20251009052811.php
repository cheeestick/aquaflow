<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251009052811 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE regenerate (id INT AUTO_INCREMENT NOT NULL, stock VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE product DROP FOREIGN KEY FK_D34A04AD12469DE2');
        $this->addSql('DROP INDEX IDX_D34A04AD12469DE2 ON product');
        $this->addSql('ALTER TABLE product ADD product_name VARCHAR(255) NOT NULL, ADD type VARCHAR(255) NOT NULL, ADD price NUMERIC(10, 0) NOT NULL, ADD unit VARCHAR(255) NOT NULL, DROP category_id, DROP customer_name, DROP items, DROP address, DROP status, DROP total');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE regenerate');
        $this->addSql('ALTER TABLE product ADD category_id INT DEFAULT NULL, ADD customer_name VARCHAR(255) NOT NULL, ADD items VARCHAR(255) NOT NULL, ADD address VARCHAR(255) NOT NULL, ADD status VARCHAR(255) NOT NULL, ADD total VARCHAR(255) NOT NULL, DROP product_name, DROP type, DROP price, DROP unit');
        $this->addSql('ALTER TABLE product ADD CONSTRAINT FK_D34A04AD12469DE2 FOREIGN KEY (category_id) REFERENCES category (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_D34A04AD12469DE2 ON product (category_id)');
    }
}
