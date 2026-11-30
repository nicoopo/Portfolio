<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Projet Metro3D (carte 3D du réseau d'Île-de-France en temps réel), rédigé d'après le README du dépôt ;
 * capture prise sur la prod (https://metro3d.nicolascataluna.fr). SecureScan : lien vers sa démo en ligne.
 */
final class Version20261130190000 extends AbstractMigration
{
    private const SLUG = 'metro3d';

    private const DETAILS = <<<'TXT'
        Une carte en 3D des transports d’Île-de-France en temps réel : métro, RER, Transilien, tramway, TER, téléphérique, funiculaire et bus. Chaque rame avance sur la carte, entre les immeubles en relief de Paris, à la position où elle se trouve à ce moment-là.

        Les lignes et les arrêts viennent du GTFS d’Île-de-France Mobilités, importé chaque nuit dans PostgreSQL avec PostGIS. Beaucoup de tracés officiels sont faux (le tracé de la ligne 14 vers Saint-Denis fait 135 km au lieu de 28) : chaque tracé est donc reconstruit arrêt par arrêt. Toutes les 90 secondes, un worker Symfony Messenger fait un seul appel à l’API temps réel PRIM pour tout le réseau, une réponse d’environ 75 Mo lue en flux, estime la position de chaque rame et la publie par Mercure. Le navigateur anime ensuite les rames entre deux mises à jour.

        Côté front, la carte est faite avec MapLibre GL et les tuiles OpenStreetMap, et les rames sont dessinées avec Three.js dans une couche personnalisée de la carte. La page affiche aussi l’info trafic de chaque ligne, une recherche de ligne ou d’arrêt, et un thème de nuit.

        La difficulté : les données temps réel ne donnent pas la position des trains, seulement les prochains passages à chaque arrêt, et elles ne sont pas organisées pareil pour les lignes RATP et les lignes SNCF. Il a fallu deux méthodes d’estimation et un quota de 1 000 appels par jour à tenir. J’en retiens beaucoup de géométrie, de traitement de gros volumes de données en PHP et de temps réel avec Mercure.
        TXT;

    private const TRADUCTIONS = [
        'en' => [
            'description' => 'A real-time 3D map of Île-de-France public transport: every metro, RER, tram and bus moving across Paris.',
            'details' => <<<'TXT'
                A real-time 3D map of Île-de-France public transport: metro, RER, Transilien, tram, TER, cable car, funicular and buses. Each train moves on the map, among the 3D buildings of Paris, to where it is right now.

                Lines and stops come from the Île-de-France Mobilités GTFS, imported every night into PostgreSQL with PostGIS. Many official shapes are wrong (the line 14 shape towards Saint-Denis is 135 km long instead of 28), so each shape is rebuilt stop by stop. Every 90 seconds, a Symfony Messenger worker makes a single call to the PRIM real-time API for the whole network, a response of about 75 MB read as a stream, estimates the position of each train and publishes it over Mercure. The browser then animates the trains between two updates.

                On the front end, the map uses MapLibre GL with OpenStreetMap tiles, and the trains are drawn with Three.js in a custom map layer. The page also shows the traffic status of each line, a line or stop search, and a night theme.

                The challenge: the real-time data does not give train positions, only the next arrivals at each stop, and it is not organised the same way for RATP and SNCF lines. It took two estimation methods, within a quota of 1,000 calls a day. What I take away: a lot of geometry, processing large data volumes in PHP, and real time with Mercure.
                TXT,
        ],
        'de' => [
            'description' => 'Eine 3D-Echtzeitkarte des Nahverkehrs der Île-de-France: jede Metro, jeder RER, jede Tram und jeder Bus bewegt sich durch Paris.',
            'details' => <<<'TXT'
                Eine 3D-Echtzeitkarte des Nahverkehrs der Île-de-France: Metro, RER, Transilien, Tram, TER, Seilbahn, Standseilbahn und Busse. Jeder Zug bewegt sich auf der Karte, zwischen den 3D-Gebäuden von Paris, an die Stelle, an der er sich gerade befindet.

                Linien und Haltestellen stammen aus dem GTFS von Île-de-France Mobilités, das jede Nacht in PostgreSQL mit PostGIS importiert wird. Viele offizielle Streckenverläufe sind falsch (der Verlauf der Linie 14 nach Saint-Denis ist 135 km statt 28 km lang), deshalb wird jeder Verlauf Haltestelle für Haltestelle neu aufgebaut. Alle 90 Sekunden macht ein Symfony-Messenger-Worker einen einzigen Aufruf der Echtzeit-API PRIM für das ganze Netz, eine Antwort von etwa 75 MB, die als Stream gelesen wird, schätzt die Position jedes Zuges und veröffentlicht sie über Mercure. Der Browser animiert die Züge dann zwischen zwei Aktualisierungen.

                Im Frontend nutzt die Karte MapLibre GL mit OpenStreetMap-Kacheln, und die Züge werden mit Three.js in einer eigenen Kartenebene gezeichnet. Die Seite zeigt außerdem die Verkehrslage jeder Linie, eine Suche nach Linien oder Haltestellen und ein Nachtdesign.

                Die Schwierigkeit: Die Echtzeitdaten liefern keine Zugpositionen, nur die nächsten Ankünfte an jeder Haltestelle, und sie sind für RATP- und SNCF-Linien unterschiedlich aufgebaut. Es brauchte zwei Schätzverfahren, bei einem Kontingent von 1.000 Aufrufen pro Tag. Was ich mitnehme: viel Geometrie, die Verarbeitung großer Datenmengen in PHP und Echtzeit mit Mercure.
                TXT,
        ],
        'es' => [
            'description' => 'Un mapa 3D en tiempo real del transporte público de Île-de-France: cada metro, RER, tranvía y autobús en movimiento por París.',
            'details' => <<<'TXT'
                Un mapa 3D en tiempo real del transporte público de Île-de-France: metro, RER, Transilien, tranvía, TER, teleférico, funicular y autobuses. Cada tren avanza por el mapa, entre los edificios en relieve de París, hasta donde se encuentra en ese momento.

                Las líneas y las paradas proceden del GTFS de Île-de-France Mobilités, importado cada noche en PostgreSQL con PostGIS. Muchos trazados oficiales son erróneos (el de la línea 14 hacia Saint-Denis mide 135 km en lugar de 28), así que cada trazado se reconstruye parada por parada. Cada 90 segundos, un worker de Symfony Messenger hace una sola llamada a la API en tiempo real PRIM para toda la red, una respuesta de unos 75 MB leída en flujo, estima la posición de cada tren y la publica mediante Mercure. El navegador anima después los trenes entre dos actualizaciones.

                En el front, el mapa usa MapLibre GL con teselas de OpenStreetMap, y los trenes se dibujan con Three.js en una capa personalizada del mapa. La página muestra también el estado del tráfico de cada línea, un buscador de líneas o paradas y un tema nocturno.

                La dificultad: los datos en tiempo real no dan la posición de los trenes, solo las próximas llegadas a cada parada, y no están organizados igual para las líneas de la RATP y de la SNCF. Hicieron falta dos métodos de estimación, con un cupo de 1.000 llamadas al día. Me quedo con mucha geometría, el tratamiento de grandes volúmenes de datos en PHP y el tiempo real con Mercure.
                TXT,
        ],
        'it' => [
            'description' => 'Una mappa 3D in tempo reale dei trasporti pubblici dell’Île-de-France: ogni metro, RER, tram e autobus in movimento per Parigi.',
            'details' => <<<'TXT'
                Una mappa 3D in tempo reale dei trasporti pubblici dell’Île-de-France: metro, RER, Transilien, tram, TER, funivia, funicolare e autobus. Ogni treno avanza sulla mappa, tra gli edifici in rilievo di Parigi, fino al punto in cui si trova in quel momento.

                Linee e fermate provengono dal GTFS di Île-de-France Mobilités, importato ogni notte in PostgreSQL con PostGIS. Molti tracciati ufficiali sono sbagliati (quello della linea 14 verso Saint-Denis è lungo 135 km invece di 28), quindi ogni tracciato viene ricostruito fermata per fermata. Ogni 90 secondi, un worker Symfony Messenger fa una sola chiamata all’API in tempo reale PRIM per tutta la rete, una risposta di circa 75 MB letta in streaming, stima la posizione di ogni treno e la pubblica tramite Mercure. Il browser anima poi i treni tra due aggiornamenti.

                Sul front-end, la mappa usa MapLibre GL con le tessere di OpenStreetMap, e i treni sono disegnati con Three.js in un livello personalizzato della mappa. La pagina mostra anche lo stato del traffico di ogni linea, una ricerca di linee o fermate e un tema notturno.

                La difficoltà: i dati in tempo reale non danno la posizione dei treni, solo i prossimi passaggi a ogni fermata, e non sono organizzati allo stesso modo per le linee RATP e SNCF. Sono serviti due metodi di stima, con una quota di 1.000 chiamate al giorno. Ne ricavo molta geometria, l’elaborazione di grandi volumi di dati in PHP e il tempo reale con Mercure.
                TXT,
        ],
        'pt' => [
            'description' => 'Um mapa 3D em tempo real dos transportes públicos da Île-de-France: cada metro, RER, elétrico e autocarro em movimento por Paris.',
            'details' => <<<'TXT'
                Um mapa 3D em tempo real dos transportes públicos da Île-de-France: metro, RER, Transilien, elétrico, TER, teleférico, funicular e autocarros. Cada comboio avança no mapa, entre os edifícios em relevo de Paris, até ao local onde se encontra naquele momento.

                As linhas e as paragens vêm do GTFS da Île-de-France Mobilités, importado todas as noites para o PostgreSQL com PostGIS. Muitos traçados oficiais estão errados (o da linha 14 em direção a Saint-Denis tem 135 km em vez de 28), por isso cada traçado é reconstruído paragem a paragem. A cada 90 segundos, um worker Symfony Messenger faz uma única chamada à API em tempo real PRIM para toda a rede, uma resposta de cerca de 75 MB lida em fluxo, estima a posição de cada comboio e publica-a através do Mercure. O navegador anima depois os comboios entre duas atualizações.

                No front-end, o mapa usa o MapLibre GL com mosaicos do OpenStreetMap, e os comboios são desenhados com Three.js numa camada personalizada do mapa. A página mostra também o estado do tráfego de cada linha, uma pesquisa de linhas ou paragens e um tema noturno.

                A dificuldade: os dados em tempo real não dão a posição dos comboios, apenas as próximas chegadas a cada paragem, e não estão organizados da mesma forma para as linhas da RATP e da SNCF. Foram precisos dois métodos de estimativa, com uma quota de 1000 chamadas por dia. Fico com muita geometria, o tratamento de grandes volumes de dados em PHP e o tempo real com o Mercure.
                TXT,
        ],
    ];

    private const COMPETENCES = ['PHP / Symfony', 'Twig', 'JavaScript / TypeScript', 'Three.js', 'MySQL / PostgreSQL', 'API REST', 'Docker', 'Git / GitHub', 'PHPUnit', 'GitHub Actions', 'Curiosité'];

    public function getDescription(): string
    {
        return 'Contenu : projet Metro3D, démo en ligne de SecureScan';
    }

    public function up(Schema $schema): void
    {
        // La liste et les liens projet précédent / suivant ne trient que sur la position : elle doit être libre
        $this->addSql('UPDATE projet SET position = position + 1 WHERE position >= 9');
        $this->addSql(
            'INSERT INTO projet (slug, titre, description, tech, image, categorie, position, details, demo, traductions)
             VALUES (:slug, :titre, :description, :tech, :image, :categorie, :position, :details, :demo, :traductions)',
            [
                'slug' => self::SLUG,
                'titre' => 'Metro3D',
                'description' => 'Une carte 3D des transports d’Île-de-France en temps réel : chaque métro, RER, tram et bus qui circule dans Paris.',
                'tech' => 'Symfony, PostGIS, Mercure, MapLibre, Three.js',
                'image' => 'symfony/metro3d.webp',
                'categorie' => 'PHP / Symfony',
                'position' => 9, // juste après SecureScan (8) : les projets suivants sont décalés d'un rang
                'details' => self::DETAILS,
                'demo' => 'https://metro3d.nicolascataluna.fr',
                'traductions' => json_encode(self::TRADUCTIONS, \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_UNICODE),
            ],
        );
        foreach (self::COMPETENCES as $competence) {
            $this->addSql(
                'INSERT INTO projet_competence (projet_id, competence_id) SELECT p.id, c.id FROM projet p, competence c WHERE p.slug = :slug AND c.nom = :nom',
                ['slug' => self::SLUG, 'nom' => $competence],
            );
        }
        $this->addSql("UPDATE projet SET demo = 'https://securescan.nicolascataluna.fr' WHERE slug = 'securescan' AND demo IS NULL");
    }

    public function down(Schema $schema): void
    {
        $this->addSql("DELETE FROM projet_competence WHERE projet_id = (SELECT id FROM projet WHERE slug = 'metro3d')");
        $this->addSql("DELETE FROM projet WHERE slug = 'metro3d'");
        $this->addSql('UPDATE projet SET position = position - 1 WHERE position >= 10');
        $this->addSql("UPDATE projet SET demo = NULL WHERE slug = 'securescan' AND demo = 'https://securescan.nicolascataluna.fr'");
    }
}
