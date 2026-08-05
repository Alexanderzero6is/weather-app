<?php

namespace Alexander\WeatherApp;

use GuzzleHttp\Client;
class WeatherService
{
    private Client $client;
    public function __construct(
        private readonly string $apiKey = 'cf9fa1059b6f2d23da015a4c0e657b8d',
        private readonly string $apiEndpoint = 'https://api.openweathermap.org/data/2.5/weather',
    ) {
        $this->client = new Client();
    }

    public function getWeather(string $city):array
    {
        $response = $this->client->get($this->apiEndpoint, [
            'query' => [
                'q' => $city,
                'appid' => $this->apiKey,
                'units' => 'metric'
            ]
        ]);

        $weatherData = json_decode($response->getBody()->getContents(), true);

        return [
            'city' => $weatherData['name'],
            'temperature' => $weatherData['main']['temp'],
            'description' => $weatherData['weather'][0]['description'],
            'humidity' => $weatherData['main']['humidity'],
        ];
    }
}
