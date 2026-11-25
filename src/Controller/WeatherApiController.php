<?php

namespace App\Controller;

use App\Entity\Measurement;
use App\Service\WeatherUtil;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherApiController extends AbstractController
{
    #[Route('/api/v1/weather', name: 'app_weather_api')]
    public function index(
        #[MapQueryParameter] string $country,
        #[MapQueryParameter] string $city,
        WeatherUtil $weatherUtil,
        #[MapQueryParameter(validationFailedStatusCode: Response::HTTP_BAD_REQUEST)] string $format = 'json',
        #[MapQueryParameter('twig')] bool $twig = false,
    ): Response {
        if (!in_array($format, ['json', 'csv'], true)) {
            throw new BadRequestHttpException('Invalid query parameter "format".');
        }

        $measurements = $weatherUtil->getWeatherForCountryAndCity($country, $city);
        $rows = array_map(static fn (Measurement $measurement) => [
            'date' => $measurement->getDate()->format('Y-m-d'),
            'celsius' => $measurement->getCelsius(),
            'fahrenheit' => $measurement->getFahrenheit(),
        ], $measurements);

        $data = [
            'city' => $city,
            'country' => $country,
            'measurements' => $rows,
        ];

        if ($twig) {
            $response = new Response();
            $response->headers->set('Content-Type', $format === 'csv'
                ? 'text/plain; charset=UTF-8'
                : 'application/json');

            return $this->render("weather_api/index.$format.twig", $data, $response);
        }

        if ($format === 'csv') {
            $location = array_map(
                static fn (string $value) => strpbrk($value, ",\"\r\n") === false
                    ? $value
                    : '"' . str_replace('"', '""', $value) . '"',
                [$city, $country],
            );
            $csv = "city,country,date,celsius,fahrenheit\r\n";
            foreach ($rows as $row) {
                $csv .= implode(',', [...$location, $row['date'], $row['celsius'], $row['fahrenheit']]) . "\r\n";
            }

            return new Response($csv, 200, [
                'Content-Type' => 'text/plain; charset=UTF-8',
            ]);
        }

        return $this->json($data);
    }
}
