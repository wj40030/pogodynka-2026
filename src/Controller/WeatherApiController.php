<?php

namespace App\Controller;

use App\Entity\Measurement;
use App\Service\WeatherUtil;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherApiController extends AbstractController
{
    #[Route('/api/v1/weather', name: 'app_weather_api')]
    public function index(
        #[MapQueryParameter] string $country,
        #[MapQueryParameter] string $city,
        WeatherUtil $weatherUtil,
    ): JsonResponse {
        $measurements = $weatherUtil->getWeatherForCountryAndCity($country, $city);

        return $this->json([
            'city' => $city,
            'country' => $country,
            'measurements' => array_map(static fn (Measurement $measurement) => [
                'date' => $measurement->getDate()->format('Y-m-d'),
                'celsius' => $measurement->getCelsius(),
            ], $measurements),
        ]);
    }
}
