<?php

namespace App\Controller;

use App\Repository\LocationRepository;
use App\Service\WeatherUtil;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherController extends AbstractController
{
    #[Route(
        '/weather/{city}/{country}',
        name: 'app_weather',
        requirements: ['country' => '[A-Za-z]{2}'],
        defaults: ['country' => null]
    )]
    public function city(
        string $city,
        ?string $country,
        LocationRepository $locationRepository,
        WeatherUtil $util,
    ): Response
    {
        $location = $locationRepository->findOneByCityAndCountry($city, $country);

        if ($location === null) {
            throw $this->createNotFoundException('Location not found.');
        }
        $measurements = $util->getWeatherForCountryAndCity($country, $city);

        return $this->render('weather/city.html.twig', [
            'controller_name' => 'WeatherController',
            'location' => $location,
            'measurements' => $measurements,
        ]);
    }
}
