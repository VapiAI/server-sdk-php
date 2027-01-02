<?php

namespace Vapi\ProviderResources;

use Psr\Http\Client\ClientInterface;
use Vapi\Core\Client\RawClient;
use Vapi\ProviderResources\Types\ProviderResourceControllerGetProviderResourcesPaginatedRequestProvider;
use Vapi\ProviderResources\Types\ProviderResourceControllerGetProviderResourcesPaginatedRequestResourceName;
use Vapi\ProviderResources\Requests\ProviderResourceControllerGetProviderResourcesPaginatedRequest;
use Vapi\Types\ProviderResourcePaginatedResponse;
use Vapi\Exceptions\VapiException;
use Vapi\Exceptions\VapiApiException;
use Vapi\Core\Json\JsonSerializer;
use Vapi\Core\Json\JsonApiRequest;
use Vapi\Environments;
use Vapi\Core\Client\HttpMethod;
use JsonException;
use Psr\Http\Client\ClientExceptionInterface;
use Vapi\ProviderResources\Types\ProviderResourceControllerCreateProviderResourceRequestProvider;
use Vapi\ProviderResources\Types\ProviderResourceControllerCreateProviderResourceRequestResourceName;
use Vapi\ProviderResources\Requests\ProviderResourceControllerCreateProviderResourceRequest;
use Vapi\Types\ProviderResource;
use Vapi\ProviderResources\Types\ProviderResourceControllerGetProviderResourceRequestProvider;
use Vapi\ProviderResources\Types\ProviderResourceControllerGetProviderResourceRequestResourceName;
use Vapi\ProviderResources\Types\ProviderResourceControllerDeleteProviderResourceRequestProvider;
use Vapi\ProviderResources\Types\ProviderResourceControllerDeleteProviderResourceRequestResourceName;
use Vapi\ProviderResources\Types\ProviderResourceControllerUpdateProviderResourceRequestProvider;
use Vapi\ProviderResources\Types\ProviderResourceControllerUpdateProviderResourceRequestResourceName;
use Vapi\ProviderResources\Requests\ProviderResourceControllerUpdateProviderResourceRequest;

class ProviderResourcesClient
{
    /**
     * @var array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options @phpstan-ignore-next-line Property is used in endpoint methods via HttpEndpointGenerator
     */
    private array $options;

    /**
     * @var RawClient $client
     */
    private RawClient $client;

    /**
     * @param RawClient $client
     * @param ?array{
     *   baseUrl?: string,
     *   client?: ClientInterface,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     * } $options
     */
    public function __construct(
        RawClient $client,
        ?array $options = null,
    ) {
        $this->client = $client;
        $this->options = $options ?? [];
    }

    /**
     * Returns a paginated list of provider resources for the authenticated organization. Filter pronunciation dictionaries by provider, resource ID, or creation and update timestamps.
     *
     * @param value-of<ProviderResourceControllerGetProviderResourcesPaginatedRequestProvider> $provider The provider (e.g., 11labs)
     * @param value-of<ProviderResourceControllerGetProviderResourcesPaginatedRequestResourceName> $resourceName The resource name (e.g., pronunciation-dictionary)
     * @param ProviderResourceControllerGetProviderResourcesPaginatedRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ProviderResourcePaginatedResponse
     * @throws VapiException
     * @throws VapiApiException
     */
    public function providerResourceControllerGetProviderResourcesPaginated(string $provider, string $resourceName, ProviderResourceControllerGetProviderResourcesPaginatedRequest $request = new ProviderResourceControllerGetProviderResourcesPaginatedRequest(), ?array $options = null): ?ProviderResourcePaginatedResponse
    {
        $options = array_merge($this->options, $options ?? []);
        $query = [];
        if ($request->id != null) {
            $query['id'] = $request->id;
        }
        if ($request->resourceId != null) {
            $query['resourceId'] = $request->resourceId;
        }
        if ($request->page != null) {
            $query['page'] = $request->page;
        }
        if ($request->sortOrder != null) {
            $query['sortOrder'] = $request->sortOrder;
        }
        if ($request->sortBy != null) {
            $query['sortBy'] = $request->sortBy;
        }
        if ($request->limit != null) {
            $query['limit'] = $request->limit;
        }
        if ($request->createdAtGt != null) {
            $query['createdAtGt'] = JsonSerializer::serializeDateTime($request->createdAtGt);
        }
        if ($request->createdAtLt != null) {
            $query['createdAtLt'] = JsonSerializer::serializeDateTime($request->createdAtLt);
        }
        if ($request->createdAtGe != null) {
            $query['createdAtGe'] = JsonSerializer::serializeDateTime($request->createdAtGe);
        }
        if ($request->createdAtLe != null) {
            $query['createdAtLe'] = JsonSerializer::serializeDateTime($request->createdAtLe);
        }
        if ($request->updatedAtGt != null) {
            $query['updatedAtGt'] = JsonSerializer::serializeDateTime($request->updatedAtGt);
        }
        if ($request->updatedAtLt != null) {
            $query['updatedAtLt'] = JsonSerializer::serializeDateTime($request->updatedAtLt);
        }
        if ($request->updatedAtGe != null) {
            $query['updatedAtGe'] = JsonSerializer::serializeDateTime($request->updatedAtGe);
        }
        if ($request->updatedAtLe != null) {
            $query['updatedAtLe'] = JsonSerializer::serializeDateTime($request->updatedAtLe);
        }
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "provider/{$provider}/{$resourceName}",
                    method: HttpMethod::GET,
                    query: $query,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return ProviderResourcePaginatedResponse::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new VapiException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new VapiException(message: $e->getMessage(), previous: $e);
        }
        throw new VapiApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Creates a pronunciation-dictionary resource for a supported provider, currently Cartesia or ElevenLabs.
     *
     * @param value-of<ProviderResourceControllerCreateProviderResourceRequestProvider> $provider The provider (e.g., 11labs)
     * @param value-of<ProviderResourceControllerCreateProviderResourceRequestResourceName> $resourceName The resource name (e.g., pronunciation-dictionary)
     * @param ProviderResourceControllerCreateProviderResourceRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ProviderResource
     * @throws VapiException
     * @throws VapiApiException
     */
    public function providerResourceControllerCreateProviderResource(string $provider, string $resourceName, ProviderResourceControllerCreateProviderResourceRequest $request, ?array $options = null): ?ProviderResource
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "provider/{$provider}/{$resourceName}",
                    method: HttpMethod::POST,
                    body: $request->body,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return ProviderResource::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new VapiException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new VapiException(message: $e->getMessage(), previous: $e);
        }
        throw new VapiApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Returns the provider resource identified by its Vapi resource ID.
     *
     * @param value-of<ProviderResourceControllerGetProviderResourceRequestProvider> $provider The provider (e.g., 11labs)
     * @param value-of<ProviderResourceControllerGetProviderResourceRequestResourceName> $resourceName The resource name (e.g., pronunciation-dictionary)
     * @param string $id The unique identifier of the provider resource.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ProviderResource
     * @throws VapiException
     * @throws VapiApiException
     */
    public function providerResourceControllerGetProviderResource(string $provider, string $resourceName, string $id, ?array $options = null): ?ProviderResource
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "provider/{$provider}/{$resourceName}/{$id}",
                    method: HttpMethod::GET,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return ProviderResource::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new VapiException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new VapiException(message: $e->getMessage(), previous: $e);
        }
        throw new VapiApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Deletes the provider resource identified by its Vapi resource ID.
     *
     * @param value-of<ProviderResourceControllerDeleteProviderResourceRequestProvider> $provider The provider (e.g., 11labs)
     * @param value-of<ProviderResourceControllerDeleteProviderResourceRequestResourceName> $resourceName The resource name (e.g., pronunciation-dictionary)
     * @param string $id The unique identifier of the provider resource.
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ProviderResource
     * @throws VapiException
     * @throws VapiApiException
     */
    public function providerResourceControllerDeleteProviderResource(string $provider, string $resourceName, string $id, ?array $options = null): ?ProviderResource
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "provider/{$provider}/{$resourceName}/{$id}",
                    method: HttpMethod::DELETE,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return ProviderResource::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new VapiException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new VapiException(message: $e->getMessage(), previous: $e);
        }
        throw new VapiApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }

    /**
     * Updates the provider resource identified by its Vapi resource ID.
     *
     * @param value-of<ProviderResourceControllerUpdateProviderResourceRequestProvider> $provider The provider (e.g., 11labs)
     * @param value-of<ProviderResourceControllerUpdateProviderResourceRequestResourceName> $resourceName The resource name (e.g., pronunciation-dictionary)
     * @param string $id The unique identifier of the provider resource.
     * @param ProviderResourceControllerUpdateProviderResourceRequest $request
     * @param ?array{
     *   baseUrl?: string,
     *   maxRetries?: int,
     *   timeout?: float,
     *   headers?: array<string, string>,
     *   queryParameters?: array<string, mixed>,
     *   bodyProperties?: array<string, mixed>,
     * } $options
     * @return ?ProviderResource
     * @throws VapiException
     * @throws VapiApiException
     */
    public function providerResourceControllerUpdateProviderResource(string $provider, string $resourceName, string $id, ProviderResourceControllerUpdateProviderResourceRequest $request, ?array $options = null): ?ProviderResource
    {
        $options = array_merge($this->options, $options ?? []);
        try {
            $response = $this->client->sendRequest(
                new JsonApiRequest(
                    baseUrl: $options['baseUrl'] ?? $this->client->options['baseUrl'] ?? Environments::Default_->value,
                    path: "provider/{$provider}/{$resourceName}/{$id}",
                    method: HttpMethod::PATCH,
                    body: $request->body,
                ),
                $options,
            );
            $statusCode = $response->getStatusCode();
            if ($statusCode >= 200 && $statusCode < 400) {
                $json = $response->getBody()->getContents();
                if (empty($json)) {
                    return null;
                }
                return ProviderResource::fromJson($json);
            }
        } catch (JsonException $e) {
            throw new VapiException(message: "Failed to deserialize response: {$e->getMessage()}", previous: $e);
        } catch (ClientExceptionInterface $e) {
            throw new VapiException(message: $e->getMessage(), previous: $e);
        }
        throw new VapiApiException(
            message: 'API request failed',
            statusCode: $statusCode,
            body: $response->getBody()->getContents(),
        );
    }
}
