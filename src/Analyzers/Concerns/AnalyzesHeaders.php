<?php

namespace BaerSoftware\LaraBeacon\Analyzers\Concerns;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

trait AnalyzesHeaders
{
    /**
     * The Guzzle client instance.
     *
     * @var \GuzzleHttp\Client
     */
    protected $client;

    /**
     * Whether the last inspected URL answered with HTTP 401, so that its headers say nothing about the application.
     *
     * @var bool
     */
    protected $authenticationRequired = false;

    /**
     * Set the Guzzle client.
     *
     * @param \GuzzleHttp\Client $client
     */
    public function setClient(Client $client)
    {
        $this->client = $client;
    }

    /**
     * Determine if the header(s) exist on the URL.
     *
     * @param string|null $url
     * @param string|array $headers
     * @param array $options
     * @return bool
     */
    protected function headerExistsOnUrl($url, $headers, $options = [])
    {
        $this->authenticationRequired = false;

        if (is_null($url)) {
            // If we can't find the route, we cannot perform this check.
            return false;
        }

        try {
            $response = $this->client->get($url, array_merge(['http_errors' => false], $options));
            $this->authenticationRequired = $response->getStatusCode() === 401;

            return collect($headers)->contains(function ($header) use ($response) {
                return $response->hasHeader($header);
            });
        } catch (GuzzleException $e) {
            return false;
        }
    }

    /**
     * Get the headers on the URL.
     *
     * @param  string|null  $url
     * @param  string  $header
     * @param  array  $options
     * @return array
     */
    protected function getHeadersOnUrl($url, string $header, $options = [])
    {
        $this->authenticationRequired = false;

        if (is_null($url)) {
            // If we can't find the route, we cannot perform this check.
            return [];
        }

        try {
            $response = $this->client->get($url, array_merge(['http_errors' => false], $options));
            $this->authenticationRequired = $response->getStatusCode() === 401;

            return $response->getHeader($header);
        } catch (GuzzleException $e) {
            return [];
        }
    }

    /**
     * Mark the analyzer as failed, or as not applicable when the URL could not be inspected without authentication.
     *
     * @return void
     */
    protected function markFailedUnlessAuthenticationRequired()
    {
        if ($this->authenticationRequired) {
            $this->markSkipped('The inspected URL answered with HTTP 401, for example because of HTTP basic authentication, so the application\'s own response headers could not be inspected. Run the scan where the URL is reachable without authentication, or set larabeacon.guest_url to a page that is.');
        } else {
            $this->markFailed();
        }
    }
}
