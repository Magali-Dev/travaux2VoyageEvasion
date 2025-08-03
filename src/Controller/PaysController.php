<?php
// src/Controller/PaysController.php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;

class PaysController extends AbstractController
{
    #[Route('/pays/{name}', name: 'app_pays')]
    public function show(string $name)
    {
        // Récupère les données du pays (à adapter)
        $pays = $this->getPaysData($name);
        
        if (!$pays) {
            throw $this->createNotFoundException('Pays non trouvé');
        }

        return $this->render('pays/pays.html.twig', [
            'pays' => $pays
        ]);
    }

    private function getPaysData(string $name): ?array
    {
        // Base de données des pays
        $tousLesPays = [
            'france' => [
                'title' => 'France',
                'description' => 'Découvrez les merveilles de la France...',
                'images' => ['france/biarritz.jpg', 'france/etretat.jpg', 'france/mont-saint-michel.jpg'],
                'highlights' => ['Mont saint Michel', 'Etretat de Normandie', 'Biarritz']
            ],
            'autriche' => [
                'title' => 'Autriche',
                'description' => 'Découvrez les paysages alpins et la culture viennoise...',
                'images' => ['autriche/palais.jpg', 'autriche/tyrol.jpg', 'autriche/salzbourg.jpg'],
                'highlights' => ['Palais de Schönbrunn', 'Tyrol en hiver', 'Festival de Salzbourg']
            ],
            'belgique' => [
                'title' => 'Belgique',
                'description' => 'Entre chocolat, bières et villes médiévales...',
                'images' => ['belgique/bruxelles.jpg', 'belgique/bruges.jpg', 'belgique/ardenne.jpg'],
                'highlights' => ['Grand Place de Bruxelles', 'Canaux de Bruges', 'Forêt des Ardennes']
            ],
            'finlande' => [
                'title' => 'Finlande',
                'description' => 'Terre des aurores boréales et des lacs infinis...',
                'images' => ['finlande/helsinki.jpg', 'finlande/laponie.jpg', 'finlande/lacs.jpg'],
                'highlights' => ['Aurores boréales', 'Sauna traditionnel', 'Archipel de Turku']
            ],
            'laos' => [
                'title' => 'Laos',
                'description' => 'Joyau méconnu de l\'Asie du Sud-Est...',
                'images' => ['laos/luang-prabang.jpg', 'laos/vang-vieng.jpg', 'laos/mekong.jpg'],
                'highlights' => ['Luang Prabang', 'Grottes de Vang Vieng', 'Mékong']
            ],
            'japon' => [
                'title' => 'Japon',
                'description' => 'Entre tradition et ultra-modernité...',
                'images' => ['japon/tokyo.jpg', 'japon/kyoto.jpg', 'japon/fuji.jpg'],
                'highlights' => ['Tokyo futuriste', 'Temples de Kyoto', 'Mont Fuji']
            ],
            'chine' => [
                'title' => 'Chine',
                'description' => 'Voyage à travers 5000 ans d\'histoire...',
                'images' => ['chine/muraille.jpg', 'chine/shanghai.jpg', 'chine/guilin.jpg'],
                'highlights' => ['Grande Muraille', 'Shanghai', 'Paysages de Guilin']
            ],
            'vietnam' => [
                'title' => 'Vietnam',
                'description' => 'De la baie d\'Halong aux rizières...',
                'images' => ['vietnam/halong.jpg', 'vietnam/hanoi.jpg', 'vietnam/hue.jpg'],
                'highlights' => ['Baie d\'Halong', 'Vieille ville de Hanoï', 'Citadelle de Hué']
            ],
            'ethiopie' => [
                'title' => 'Éthiopie',
                'description' => 'Berceau de l\'humanité aux paysages volcaniques...',
                'images' => ['ethiopie/lalibela.jpg', 'ethiopie/dallol.jpg', 'ethiopie/simien.jpg'],
                'highlights' => ['Églises de Lalibela', 'Désert de Dallol', 'Parc du Simien']
            ],
            'cap-vert' => [
                'title' => 'Cap-Vert',
                'description' => 'Archipel aux mille couleurs...',
                'images' => ['cap-vert/santiago.jpg', 'cap-vert/sal.jpg', 'cap-vert/fogo.jpg'],
                'highlights' => ['Plages de Sal', 'Volcan de Fogo', 'Culture créole']
            ],
            'sahara' => [
                'title' => 'Sahara',
                'description' => 'Le plus grand désert chaud du monde...',
                'images' => ['sahara/dunes.jpg', 'sahara/tassili.jpg', 'sahara/oasis.jpg'],
                'highlights' => ['Dunes de sable', 'Art rupestre du Tassili', 'Oasis traditionnelles']
            ],
            'mali' => [
                'title' => 'Mali',
                'description' => 'Au cœur de l\'Afrique historique...',
                'images' => ['mali/tombouctou.jpg', 'mali/djenne.jpg', 'mali/pays-dogon.jpg'],
                'highlights' => ['Tombouctou', 'Mosquée de Djenné', 'Pays Dogon']
            ],
            'usa' => [
                'title' => 'États-Unis',
                'description' => 'D\'est en ouest, une diversité époustouflante...',
                'images' => ['usa/ny.jpg', 'usa/grand-canyon.jpg', 'usa/san-francisco.jpg'],
                'highlights' => ['New York', 'Grand Canyon', 'Côte Ouest']
            ],
            'colombie' => [
                'title' => 'Colombie',
                'description' => 'Entre Caraïbes, Andes et Amazonie...',
                'images' => ['colombie/cartagena.jpg', 'colombie/bogota.jpg', 'colombie/cafe.jpg'],
                'highlights' => ['Cartagène', 'Bogotá', 'Zone caféière']
            ],
            'perou' => [
                'title' => 'Pérou',
                'description' => 'Mystères incas et biodiversité...',
                'images' => ['perou/machu-picchu.jpg', 'perou/cuzco.jpg', 'perou/titicaca.jpg'],
                'highlights' => ['Machu Picchu', 'Vallée sacrée', 'Lac Titicaca']
            ],
            'canada' => [
                'title' => 'Canada',
                'description' => 'Nature sauvage et villes cosmopolites...',
                'images' => ['canada/montreal.jpg', 'canada/rockies.jpg', 'canada/banff.jpg'],
                'highlights' => ['Montréal', 'Rocheuses', 'Parc Banff']
            ],
            'bali' => [
                'title' => 'Bali',
                'description' => 'Île des dieux et des rizières en terrasses...',
                'images' => ['bali/ubud.jpg', 'bali/plage.jpg', 'bali/temple.jpg'],
                'highlights' => ['Ubud', 'Plages de sable blanc', 'Temples hindous']
            ],
            'hawai' => [
                'title' => 'Hawaii',
                'description' => 'Archipel volcanique du Pacifique...',
                'images' => ['hawai/honolulu.jpg', 'hawai/volcan.jpg', 'hawai/plage.jpg'],
                'highlights' => ['Honolulu', 'Volcans actifs', 'Culture polynésienne']
            ],
            'bora-bora' => [
                'title' => 'Bora Bora',
                'description' => 'Le lagon le plus célèbre du monde...',
                'images' => ['bora-bora/lagon.jpg', 'bora-bora/mont-otemanu.jpg', 'bora-bora/plage.jpg'],
                'highlights' => ['Lagon turquoise', 'Mont Otemanu', 'Villas sur pilotis']
            ]
        ];

                return $tousLesPays[strtolower($name)] ?? null;
            }
        }
    