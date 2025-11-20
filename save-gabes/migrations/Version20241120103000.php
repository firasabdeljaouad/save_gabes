<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20241120103000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add reporter relation between pollution_source and user tables';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE pollution_source ADD reporter_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE pollution_source ADD CONSTRAINT FK_pollution_source_reporter FOREIGN KEY (reporter_id) REFERENCES `user` (id) ON DELETE SET NULL');
        $this->addSql('CREATE INDEX IDX_pollution_source_reporter ON pollution_source (reporter_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE pollution_source DROP FOREIGN KEY FK_pollution_source_reporter');
        $this->addSql('DROP INDEX IDX_pollution_source_reporter ON pollution_source');
        $this->addSql('ALTER TABLE pollution_source DROP reporter_id');
    }
}


