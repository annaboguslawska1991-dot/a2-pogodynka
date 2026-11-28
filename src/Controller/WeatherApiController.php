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
    #[Route('/api/v1/weather', name: 'app_weather_api', methods: ['GET'])]
    public function index(
        #[MapQueryParameter] string $country,
        #[MapQueryParameter] string $city,
        WeatherUtil $weatherUtil,
        #[MapQueryParameter] string $format = 'json',
        #[MapQueryParameter('twig')] bool $twig = false
    ): Response
    {
        $measurements = $weatherUtil->getWeatherForCountryAndCity(
            $country,
            $city
        );

        if (!in_array($format, ['json', 'csv'], true)) {
            throw new BadRequestHttpException('Dozwolone formaty: json i csv.');
        }

        // Generowanie odpowiedzi za pomocą TWIG
        if ($twig) {

            if ($format === 'json') {
                $response = $this->render('weather_api/index.json.twig', [
                    'city' => $city,
                    'country' => $country,
                    'measurements' => $measurements,
                ]);

                $response->headers->set(
                    'Content-Type',
                    'application/json; charset=UTF-8'
                );

                return $response;
            }

            if ($format === 'csv') {
                $response = $this->render('weather_api/index.csv.twig', [
                    'city' => $city,
                    'country' => $country,
                    'measurements' => $measurements,
                ]);

                $response->headers->set(
                    'Content-Type',
                    'text/plain; charset=UTF-8'
                );

                return $response;
            }
        }

        // Generowanie JSON za pomocą PHP
        if ($format === 'json') {
            return $this->json([
                'city' => $city,
                'country' => $country,
                'measurements' => array_map(fn(Measurement $m) => [
                    'date' => $m->getDate()->format('Y-m-d'),
                    'celsius' => $m->getCelsius(),
                    'fahrenheit' => $m->getFahrenheit(),

                ], $measurements),
            ]);
        }

        // Generowanie CSV za pomocą PHP
        if ($format === 'csv') {
            $rows = ['city,country,date,celsius,fahrenheit'];

            foreach ($measurements as $m) {
                $rows[] = sprintf(
                    '%s,%s,%s,%s,%s',
                    $city,
                    $country,
                    $m->getDate()->format('Y-m-d'),
                    $m->getCelsius(),
                    $m->getFahrenheit()

                );
            }

            return new Response(
                implode("\n", $rows) . "\n",
                Response::HTTP_OK,
                ['Content-Type' => 'text/csv; charset=UTF-8']
            );
        }

        throw new BadRequestHttpException('Niepoprawny format.');
    }
}
