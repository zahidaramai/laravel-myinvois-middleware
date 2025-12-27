<?php

namespace ZahidAramai\MyInvoisMiddleware\Facades;

use Illuminate\Support\Facades\Facade;
use ZahidAramai\MyInvoisMiddleware\MyInvoisClient;

/**
 * @method static array createSession(array $params = [])
 * @method static array submitDocuments(array $documents, array $options = [])
 * @method static array getSubmission(string $submissionId, array $queryParams = [])
 * @method static array validateTin(string $tin, string $idType, string $idValue)
 * @method static array getSubmissions(array $filters = [])
 * @method static array getDocument(string $submissionId, string $documentId)
 * @method static array cancelDocument(string $documentId, string $reason)
 * @method static \GuzzleHttp\Client getHttpClient()
 *
 * @see \ZahidAramai\MyInvoisMiddleware\MyInvoisClient
 */
class MyInvois extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return MyInvoisClient::class;
    }
}
