<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Positions de projet uniques : la liste et les liens précédent / suivant ne trient que sur la position,
 * et Topologie Cisco partageait la 8 avec SecureScan. Cisco passe juste avant Serveur Web Debian (même catégorie).
 */
final class Version20261130200000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Projets : position de Topologie Cisco distincte de celle de SecureScan';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("UPDATE projet SET position = position + 1 WHERE position >= 10");
        $this->addSql("UPDATE projet SET position = 10 WHERE slug = 'topologie-cisco' AND position = 8");
    }

    public function down(Schema $schema): void
    {
        $this->addSql("UPDATE projet SET position = 8 WHERE slug = 'topologie-cisco' AND position = 10");
        $this->addSql("UPDATE projet SET position = position - 1 WHERE position >= 11");
    }
}
