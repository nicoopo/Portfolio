<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Projet Arbre généalogique numérique, rédigé d'après le cadrage du dépôt (privé) ;
 * capture de la famille d'exemple (/arbre-3d/exemple), aucune vraie donnée familiale.
 * Pas de lien démo ni dépôt : le site demande une connexion et contient des données privées.
 */
final class Version20261223000000 extends AbstractMigration
{
    private const SLUG = 'arbre-genealogique';

    private const DETAILS = <<<'TXT'
        Une application web pour saisir sa généalogie, la consulter en 2D et l’explorer en 3D, sous la forme d’un arbre fait de fils de lumière inspiré d’Yggdrasil. La personne choisie forme le tronc, ses ancêtres les racines et ses descendants les branches, et l’arbre se reconstruit autour de n’importe qui en un clic.

        Une généalogie n’est pas un arbre mais un graphe : remariages, demi-frères, adoptions, cousins mariés. Les données sont donc modélisées en filiations et en unions, dans PostgreSQL, avec Symfony 8 et PHP 8.4. Les cycles sont interdits, les dates floues (« vers 1870 ») gardent leur texte et deux bornes pour trier, et un détecteur signale les incohérences et les doublons sans bloquer la saisie, car les archives contiennent des erreurs.

        La vue 2D utilise family-chart, basée sur D3, et la vue 3D est écrite avec Three.js. L’application calcule aussi le lien de parenté entre deux personnes (« cousin issu de germains »), importe et exporte des fichiers GEDCOM 5.5.1, affiche une carte des lieux avec Leaflet, des statistiques par génération et un curseur qui fait apparaître la famille au fil des années. La famille peut proposer des contributions, validées avant publication.

        La difficulté : un graphe familial casse en silence. Le calcul du lien de parenté et le graphe renvoyé autour d’une personne sont couverts par des tests PHPUnit, avec des demi-frères, des conjoints et des cousins mariés. Les données sont privées : connexion obligatoire, aucune page indexée, photos et actes servis par un contrôleur qui vérifie les droits, et sauvegarde chaque nuit.
        TXT;

    private const TRADUCTIONS = [
        'en' => [
            'description' => 'A web app to record a family history, browse it in 2D and explore it in 3D as a tree of light inspired by Yggdrasil.',
            'details' => <<<'TXT'
                A web app to record a family history, browse it in 2D and explore it in 3D, as a tree made of threads of light inspired by Yggdrasil. The chosen person forms the trunk, their ancestors the roots and their descendants the branches, and the tree rebuilds itself around anyone in one click.

                A family history is not a tree but a graph: remarriages, half-brothers, adoptions, married cousins. The data is therefore modelled as parent links and unions, in PostgreSQL, with Symfony 8 and PHP 8.4. Cycles are forbidden, vague dates ("about 1870") keep their text and two bounds for sorting, and a checker reports inconsistencies and duplicates without blocking data entry, because archives contain errors.

                The 2D view uses family-chart, based on D3, and the 3D view is written with Three.js. The app also works out the relationship between two people ("second cousin"), imports and exports GEDCOM 5.5.1 files, shows a map of places with Leaflet, statistics by generation, and a slider that makes the family appear over the years. Relatives can suggest contributions, which are approved before they are published.

                The challenge: a family graph breaks silently. The relationship calculation and the graph returned around a person are covered by PHPUnit tests, with half-brothers, spouses and married cousins. The data is private: login required, no indexed page, photos and records served by a controller that checks access rights, and a backup every night.
                TXT,
        ],
        'de' => [
            'description' => 'Eine Web-App, um seine Familiengeschichte zu erfassen, in 2D anzusehen und in 3D als Baum aus Licht nach dem Vorbild von Yggdrasil zu erkunden.',
            'details' => <<<'TXT'
                Eine Web-App, um seine Familiengeschichte zu erfassen, in 2D anzusehen und in 3D zu erkunden, als Baum aus Lichtfäden nach dem Vorbild von Yggdrasil. Die gewählte Person bildet den Stamm, ihre Vorfahren die Wurzeln und ihre Nachkommen die Äste, und der Baum baut sich mit einem Klick um jede beliebige Person neu auf.

                Eine Familiengeschichte ist kein Baum, sondern ein Graph: Wiederverheiratungen, Halbbrüder, Adoptionen, verheiratete Cousins. Die Daten werden daher als Abstammungen und Verbindungen modelliert, in PostgreSQL, mit Symfony 8 und PHP 8.4. Zyklen sind verboten, ungenaue Daten („um 1870“) behalten ihren Text und zwei Grenzen zum Sortieren, und eine Prüfung meldet Widersprüche und Dubletten, ohne die Eingabe zu blockieren, denn Archive enthalten Fehler.

                Die 2D-Ansicht nutzt family-chart auf Basis von D3, die 3D-Ansicht ist mit Three.js geschrieben. Die App berechnet außerdem den Verwandtschaftsgrad zwischen zwei Personen („Cousin zweiten Grades“), importiert und exportiert GEDCOM-5.5.1-Dateien, zeigt eine Karte der Orte mit Leaflet, Statistiken pro Generation und einen Regler, der die Familie im Lauf der Jahre erscheinen lässt. Die Familie kann Beiträge vorschlagen, die vor der Veröffentlichung geprüft werden.

                Die Schwierigkeit: Ein Familiengraph bricht lautlos. Die Berechnung des Verwandtschaftsgrads und der Graph rund um eine Person sind durch PHPUnit-Tests abgedeckt, mit Halbbrüdern, Ehepartnern und verheirateten Cousins. Die Daten sind privat: Anmeldung erforderlich, keine indexierte Seite, Fotos und Urkunden über einen Controller ausgeliefert, der die Rechte prüft, und jede Nacht eine Sicherung.
                TXT,
        ],
        'es' => [
            'description' => 'Una aplicación web para registrar la genealogía familiar, consultarla en 2D y explorarla en 3D como un árbol de luz inspirado en Yggdrasil.',
            'details' => <<<'TXT'
                Una aplicación web para registrar la genealogía familiar, consultarla en 2D y explorarla en 3D, como un árbol hecho de hilos de luz inspirado en Yggdrasil. La persona elegida forma el tronco, sus antepasados las raíces y sus descendientes las ramas, y el árbol se reconstruye alrededor de cualquiera con un clic.

                Una genealogía no es un árbol sino un grafo: segundas nupcias, medio hermanos, adopciones, primos casados entre sí. Por eso los datos se modelan como filiaciones y uniones, en PostgreSQL, con Symfony 8 y PHP 8.4. Los ciclos están prohibidos, las fechas aproximadas («hacia 1870») conservan su texto y dos límites para ordenar, y un detector señala incoherencias y duplicados sin bloquear la introducción de datos, porque los archivos contienen errores.

                La vista 2D usa family-chart, basada en D3, y la vista 3D está escrita con Three.js. La aplicación también calcula el parentesco entre dos personas («primo segundo»), importa y exporta archivos GEDCOM 5.5.1, muestra un mapa de los lugares con Leaflet, estadísticas por generación y un control deslizante que hace aparecer a la familia a lo largo de los años. La familia puede proponer contribuciones, que se validan antes de publicarse.

                La dificultad: un grafo familiar falla en silencio. El cálculo del parentesco y el grafo devuelto alrededor de una persona están cubiertos por pruebas PHPUnit, con medio hermanos, cónyuges y primos casados entre sí. Los datos son privados: inicio de sesión obligatorio, ninguna página indexada, fotos y actas servidas por un controlador que comprueba los permisos, y una copia de seguridad cada noche.
                TXT,
        ],
        'it' => [
            'description' => 'Un’applicazione web per registrare la genealogia di famiglia, consultarla in 2D ed esplorarla in 3D come un albero di luce ispirato a Yggdrasil.',
            'details' => <<<'TXT'
                Un’applicazione web per registrare la genealogia di famiglia, consultarla in 2D ed esplorarla in 3D, come un albero fatto di fili di luce ispirato a Yggdrasil. La persona scelta forma il tronco, i suoi antenati le radici e i suoi discendenti i rami, e l’albero si ricostruisce attorno a chiunque con un clic.

                Una genealogia non è un albero ma un grafo: seconde nozze, fratellastri, adozioni, cugini sposati tra loro. Per questo i dati sono modellati come filiazioni e unioni, in PostgreSQL, con Symfony 8 e PHP 8.4. I cicli sono vietati, le date approssimative («verso il 1870») conservano il testo e due limiti per ordinare, e un controllo segnala incoerenze e doppioni senza bloccare l’inserimento, perché gli archivi contengono errori.

                La vista 2D usa family-chart, basata su D3, e la vista 3D è scritta con Three.js. L’applicazione calcola anche la parentela tra due persone («cugino di secondo grado»), importa ed esporta file GEDCOM 5.5.1, mostra una mappa dei luoghi con Leaflet, statistiche per generazione e un cursore che fa comparire la famiglia nel corso degli anni. La famiglia può proporre contributi, convalidati prima della pubblicazione.

                La difficoltà: un grafo familiare si rompe in silenzio. Il calcolo della parentela e il grafo restituito attorno a una persona sono coperti da test PHPUnit, con fratellastri, coniugi e cugini sposati tra loro. I dati sono privati: accesso obbligatorio, nessuna pagina indicizzata, foto e atti serviti da un controller che verifica i permessi, e un backup ogni notte.
                TXT,
        ],
        'pt' => [
            'description' => 'Uma aplicação web para registar a genealogia da família, consultá-la em 2D e explorá-la em 3D como uma árvore de luz inspirada em Yggdrasil.',
            'details' => <<<'TXT'
                Uma aplicação web para registar a genealogia da família, consultá-la em 2D e explorá-la em 3D, como uma árvore feita de fios de luz inspirada em Yggdrasil. A pessoa escolhida forma o tronco, os seus antepassados as raízes e os seus descendentes os ramos, e a árvore reconstrói-se em torno de qualquer pessoa com um clique.

                Uma genealogia não é uma árvore mas um grafo: segundos casamentos, meios-irmãos, adoções, primos casados entre si. Por isso os dados são modelados como filiações e uniões, em PostgreSQL, com Symfony 8 e PHP 8.4. Os ciclos são proibidos, as datas aproximadas («por volta de 1870») mantêm o texto e dois limites para ordenar, e um detetor assinala incoerências e duplicados sem bloquear a introdução de dados, porque os arquivos contêm erros.

                A vista 2D usa family-chart, baseada em D3, e a vista 3D é escrita com Three.js. A aplicação também calcula o parentesco entre duas pessoas («primo em segundo grau»), importa e exporta ficheiros GEDCOM 5.5.1, mostra um mapa dos lugares com Leaflet, estatísticas por geração e um cursor que faz aparecer a família ao longo dos anos. A família pode propor contribuições, validadas antes da publicação.

                A dificuldade: um grafo familiar falha em silêncio. O cálculo do parentesco e o grafo devolvido em torno de uma pessoa estão cobertos por testes PHPUnit, com meios-irmãos, cônjuges e primos casados entre si. Os dados são privados: início de sessão obrigatório, nenhuma página indexada, fotos e atos servidos por um controlador que verifica as permissões, e uma cópia de segurança todas as noites.
                TXT,
        ],
    ];

    private const COMPETENCES = ['PHP / Symfony', 'Twig', 'JavaScript / TypeScript', 'Three.js', 'MySQL / PostgreSQL', 'API REST', 'Docker', 'Git / GitHub', 'PHPUnit', 'GitHub Actions', 'Rigueur'];

    public function getDescription(): string
    {
        return 'Contenu : projet Arbre généalogique numérique';
    }

    public function up(Schema $schema): void
    {
        // La liste et les liens projet précédent / suivant ne trient que sur la position : elle doit être libre
        $this->addSql('UPDATE projet SET position = position + 1 WHERE position >= 10');
        $this->addSql(
            'INSERT INTO projet (slug, titre, description, tech, image, categorie, position, details, traductions)
             VALUES (:slug, :titre, :description, :tech, :image, :categorie, :position, :details, :traductions)',
            [
                'slug' => self::SLUG,
                'titre' => 'Arbre généalogique numérique',
                'description' => 'Une application web pour saisir sa généalogie, la consulter en 2D et l’explorer en 3D, sous la forme d’un arbre de lumière inspiré d’Yggdrasil.',
                'tech' => 'Symfony, PostgreSQL, Three.js, D3, Leaflet',
                'image' => 'symfony/arbre-genealogique.webp',
                'categorie' => 'PHP / Symfony',
                'position' => 10, // juste après Metro3D (9) : les projets suivants sont décalés d'un rang
                'details' => self::DETAILS,
                'traductions' => json_encode(self::TRADUCTIONS, \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_UNICODE),
            ],
        );
        foreach (self::COMPETENCES as $competence) {
            $this->addSql(
                'INSERT INTO projet_competence (projet_id, competence_id) SELECT p.id, c.id FROM projet p, competence c WHERE p.slug = :slug AND c.nom = :nom',
                ['slug' => self::SLUG, 'nom' => $competence],
            );
        }
    }

    public function down(Schema $schema): void
    {
        $this->addSql("DELETE FROM projet_competence WHERE projet_id = (SELECT id FROM projet WHERE slug = 'arbre-genealogique')");
        $this->addSql("DELETE FROM projet WHERE slug = 'arbre-genealogique'");
        $this->addSql('UPDATE projet SET position = position - 1 WHERE position >= 11');
    }
}
