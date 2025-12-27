<?php

namespace ZahidAramai\MyInvoisMiddleware;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\RequestOptions;

class MyInvoisClient
{
    protected Client $httpClient;

    protected string $baseUrl;

    protected ?string $apiKey;

    public function __construct(
        string $baseUrl,
        ?string $apiKey = null,
        int $timeout = 30,
        int $connectTimeout = 10,
        bool $verifySsl = true
    ) {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->apiKey = $apiKey;

        $this->httpClient = new Client([
            'base_uri' => $this->baseUrl,
            'timeout' => $timeout,
            'connect_timeout' => $connectTimeout,
            'verify' => $verifySsl,
            'headers' => $this->buildHeaders(),
        ]);
    }

    /**
     * Build default headers for requests.
     *
     * @return array<string, string>
     */
    protected function buildHeaders(): array
    {
        $headers = [
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ];

        if ($this->apiKey) {
            $headers['X-API-Key'] = $this->apiKey;
        }

        return $headers;
    }

    /**
     * Create a new session with the MyInvois middleware.
     *
     * @param array<string, mixed> $params Optional session parameters
     * @return array<string, mixed>
     * @throws GuzzleException
     */
    public function createSession(array $params = []): array
    {
        $response = $this->httpClient->post('/api/sessions', [
            RequestOptions::JSON => $params,
        ]);

        return $this->decodeResponse($response);
    }

    /**
     * Submit documents (e-invoices) to the MyInvois system.
     *
     * @param array<int, array<string, mixed>> $documents Array of document data
     * @param array<string, mixed> $options Additional submission options
     * @return array<string, mixed>
     * @throws GuzzleException
     */
    public function submitDocuments(array $documents, array $options = []): array
    {
        $payload = array_merge([
            'documents' => $documents,
        ], $options);

        $response = $this->httpClient->post('/api/submissions', [
            RequestOptions::JSON => $payload,
        ]);

        return $this->decodeResponse($response);
    }

    /**
     * Get the status of a submission by its ID.
     *
     * @param string $submissionId The submission UUID
     * @param array<string, mixed> $queryParams Optional query parameters
     * @return array<string, mixed>
     * @throws GuzzleException
     */
    public function getSubmission(string $submissionId, array $queryParams = []): array
    {
        $response = $this->httpClient->get("/api/submissions/{$submissionId}", [
            RequestOptions::QUERY => $queryParams,
        ]);

        return $this->decodeResponse($response);
    }

    /**
     * Validate a Tax Identification Number (TIN).
     *
     * @param string $tin The TIN to validate
     * @param string $idType The ID type (e.g., 'NRIC', 'PASSPORT', 'BRN', 'ARMY')
     * @param string $idValue The ID value corresponding to the ID type
     * @return array<string, mixed>
     * @throws GuzzleException
     */
    public function validateTin(string $tin, string $idType, string $idValue): array
    {
        $response = $this->httpClient->get('/api/tin/validate', [
            RequestOptions::QUERY => [
                'tin' => $tin,
                'idType' => $idType,
                'idValue' => $idValue,
            ],
        ]);

        return $this->decodeResponse($response);
    }

    /**
     * Get recent submissions with optional filtering.
     *
     * @param array<string, mixed> $filters Optional filter parameters
     * @return array<string, mixed>
     * @throws GuzzleException
     */
    public function getSubmissions(array $filters = []): array
    {
        $response = $this->httpClient->get('/api/submissions', [
            RequestOptions::QUERY => $filters,
        ]);

        return $this->decodeResponse($response);
    }

    /**
     * Get a specific document by submission ID and document UUID.
     *
     * @param string $submissionId The submission UUID
     * @param string $documentId The document UUID
     * @return array<string, mixed>
     * @throws GuzzleException
     */
    public function getDocument(string $submissionId, string $documentId): array
    {
        $response = $this->httpClient->get("/api/submissions/{$submissionId}/documents/{$documentId}");

        return $this->decodeResponse($response);
    }

    /**
     * Cancel a document.
     *
     * @param string $documentId The document UUID to cancel
     * @param string $reason The cancellation reason
     * @return array<string, mixed>
     * @throws GuzzleException
     */
    public function cancelDocument(string $documentId, string $reason): array
    {
        $response = $this->httpClient->post("/api/documents/{$documentId}/cancel", [
            RequestOptions::JSON => [
                'reason' => $reason,
            ],
        ]);

        return $this->decodeResponse($response);
    }

    /**
     * Get the raw Guzzle HTTP client for advanced usage.
     *
     * @return Client
     */
    public function getHttpClient(): Client
    {
        return $this->httpClient;
    }

    /**
     * Decode a PSR-7 response to an associative array.
     *
     * @param \Psr\Http\Message\ResponseInterface $response
     * @return array<string, mixed>
     */
    protected function decodeResponse(\Psr\Http\Message\ResponseInterface $response): array
    {
        $contents = $response->getBody()->getContents();

        return json_decode($contents, true) ?? [];
    }
}
