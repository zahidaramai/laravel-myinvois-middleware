<?php

namespace ZahidAramai\MyInvoisMiddleware\Tests\Unit;

use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use ZahidAramai\MyInvoisMiddleware\MyInvoisClient;

class MyInvoisClientTest extends TestCase
{
    protected function createClientWithMockResponses(array $responses): MyInvoisClient
    {
        $mock = new MockHandler($responses);
        $handlerStack = HandlerStack::create($mock);
        $httpClient = new Client(['handler' => $handlerStack]);

        $client = new MyInvoisClient(
            baseUrl: 'https://middleware.example.com',
            apiKey: 'test-api-key'
        );

        // Use reflection to inject mock HTTP client
        $reflection = new \ReflectionClass($client);
        $property = $reflection->getProperty('httpClient');
        $property->setAccessible(true);
        $property->setValue($client, $httpClient);

        return $client;
    }

    public function test_create_session_returns_array(): void
    {
        $expectedResponse = [
            'session_id' => 'abc123',
            'expires_at' => '2024-12-31T23:59:59Z',
        ];

        $client = $this->createClientWithMockResponses([
            new Response(200, [], json_encode($expectedResponse)),
        ]);

        $result = $client->createSession();

        $this->assertIsArray($result);
        $this->assertEquals('abc123', $result['session_id']);
    }

    public function test_submit_documents_returns_submission_id(): void
    {
        $expectedResponse = [
            'submission_id' => 'sub-123',
            'status' => 'pending',
            'documents_count' => 2,
        ];

        $client = $this->createClientWithMockResponses([
            new Response(200, [], json_encode($expectedResponse)),
        ]);

        $documents = [
            ['type' => 'invoice', 'data' => ['amount' => 100]],
            ['type' => 'invoice', 'data' => ['amount' => 200]],
        ];

        $result = $client->submitDocuments($documents);

        $this->assertIsArray($result);
        $this->assertEquals('sub-123', $result['submission_id']);
        $this->assertEquals(2, $result['documents_count']);
    }

    public function test_get_submission_returns_status(): void
    {
        $expectedResponse = [
            'submission_id' => 'sub-123',
            'status' => 'completed',
            'documents' => [
                ['uuid' => 'doc-1', 'status' => 'valid'],
                ['uuid' => 'doc-2', 'status' => 'valid'],
            ],
        ];

        $client = $this->createClientWithMockResponses([
            new Response(200, [], json_encode($expectedResponse)),
        ]);

        $result = $client->getSubmission('sub-123');

        $this->assertIsArray($result);
        $this->assertEquals('completed', $result['status']);
        $this->assertCount(2, $result['documents']);
    }

    public function test_validate_tin_returns_validation_result(): void
    {
        $expectedResponse = [
            'valid' => true,
            'tin' => 'C12345678901',
            'name' => 'Test Company Sdn Bhd',
        ];

        $client = $this->createClientWithMockResponses([
            new Response(200, [], json_encode($expectedResponse)),
        ]);

        $result = $client->validateTin('C12345678901', 'BRN', '202001012345');

        $this->assertIsArray($result);
        $this->assertTrue($result['valid']);
        $this->assertEquals('C12345678901', $result['tin']);
    }

    public function test_get_submissions_returns_list(): void
    {
        $expectedResponse = [
            'data' => [
                ['submission_id' => 'sub-1', 'status' => 'completed'],
                ['submission_id' => 'sub-2', 'status' => 'pending'],
            ],
            'total' => 2,
        ];

        $client = $this->createClientWithMockResponses([
            new Response(200, [], json_encode($expectedResponse)),
        ]);

        $result = $client->getSubmissions(['status' => 'all']);

        $this->assertIsArray($result);
        $this->assertEquals(2, $result['total']);
    }

    public function test_cancel_document_returns_result(): void
    {
        $expectedResponse = [
            'document_id' => 'doc-123',
            'status' => 'cancelled',
        ];

        $client = $this->createClientWithMockResponses([
            new Response(200, [], json_encode($expectedResponse)),
        ]);

        $result = $client->cancelDocument('doc-123', 'Customer requested cancellation');

        $this->assertIsArray($result);
        $this->assertEquals('cancelled', $result['status']);
    }

    public function test_client_handles_empty_response(): void
    {
        $client = $this->createClientWithMockResponses([
            new Response(200, [], ''),
        ]);

        $result = $client->createSession();

        $this->assertIsArray($result);
        $this->assertEmpty($result);
    }

    public function test_get_http_client_returns_guzzle_instance(): void
    {
        $client = new MyInvoisClient(
            baseUrl: 'https://middleware.example.com',
            apiKey: 'test-api-key'
        );

        $httpClient = $client->getHttpClient();

        $this->assertInstanceOf(Client::class, $httpClient);
    }
}
