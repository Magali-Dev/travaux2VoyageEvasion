<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ContinentController extends AbstractController
{
    #[Route('/continent/{name}', name: 'app_continent')]
    public function show(string $name): Response
    {
        $continentData = $this->getContinentData($name);
        
        if (!$continentData) {
            throw $this->createNotFoundException('Continent non trouvé');
        }

        return $this->render('continent/continent.html.twig', [
            'continent' => $continentData,
            'allContinents' => $this->getAllContinentsData(),
        ]);
    }

    private function getContinentData(string $name): ?array
    {
        return $this->getAllContinentsData()[strtolower($name)] ?? null;
    }

    private function getAllContinentsData(): array
    {
        return [
            'asie' => [
                'title' => 'Asie',
                'description' => 'Découvrez l\'Asie, un continent de contrastes où modernité et traditions séculaires se côtoient. Des mégalopoles futuristes aux temples anciens, une expérience inoubliable vous attend.',
                'images' => ['asie/laos.jpg', 'asie/japon.jpg', 'asie/vietnam.jpg', 'asie/chine.jpg'],
                
            ],
            'afrique' => [
                'title' => 'Afrique',
                'description' => 'L\'Afrique, terre de safaris épiques, de déserts à perte de vue et de cultures vibrantes. Une aventure sensorielle hors du commun pour les voyageurs en quête d\'authenticité.',
                'images' => ['afrique/ethiopie.jpg', 'afrique/cap-vert.jpg', 'afrique/sahara.jpg', 'afrique/mali.jpg'],
                
            ],
            'europe' => [
                'title' => 'Europe',
                'description' => 'L\'Europe, berceau de la civilisation occidentale, vous offre un voyage à travers l\'histoire, l\'art et des paysages variés. Des capitales culturelles aux villages pittoresques.',
                'images' => ['europe/france.jpg', 'europe/finlande.jpg', 'europe/belgique.jpg', 'europe/autriche.jpg'],
                
            ],
            'amerique' => [
                'title' => 'Amérique',
                'description' => 'De l\'Amérique du Nord à l\'Amérique du Sud, découvrez des paysages époustouflants, des villes dynamiques et une diversité culturelle exceptionnelle.',
                'images' => ['amerique/usa.jpg', 'amerique/colombie.jpg', 'amerique/perou.jpg', 'amerique/canada.jpg'],
                
            ],
            'iles' => [
                'title' => 'Îles Paradisiaques',
                'description' => 'Échappez vers des îles de rêve aux plages de sable blanc, aux eaux turquoises et aux paysages tropicaux. Le paradis sur terre vous attend.',
                'images' => ['ile/bali.jpg', 'ile/hawai.jpg', 'ile/bora-bora.jpg'],
                
            ]
        ];
    }
}