<?php

require __DIR__ . '/vendor/autoload.php';

// use GuzzleHttp\Client;

// $client = new Client();
// $resposta = $client->request('GET', 'https://jsonplaceholder.typicode.com/todos/1');

// echo $resposta->getStatusCode();
// echo '<pre>' . $resposta->getBody() . '</pre>';


$client = new \GuzzleHttp\Client();
$response = $client->request('GET', 'https://api.chucknorris.io/jokes/random');

echo "<h1>Piada</h1>";
$responseBody = $response->getBody(); // '{"id": 123, "name": "Ada"}'

echo json_decode($responseBody, true)['value'];