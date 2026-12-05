<?php

declare(strict_types=1);

namespace Hitsteps\Typo3Analytics\Middleware;

use Hitsteps\Typo3Analytics\Loader;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Psr\Log\LoggerInterface;
use TYPO3\CMS\Core\Http\Stream;

/** Adds the Hitsteps loader to eligible public TYPO3 HTML responses. */
final class HitstepsLoader implements MiddlewareInterface
{
    public function __construct(private readonly LoggerInterface $logger)
    {
    }

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $response = $handler->handle($request);
        if ($request->getMethod() !== 'GET' || $response->getStatusCode() !== 200) {
            return $response;
        }
        $query = $request->getQueryParams();
        if (isset($query['type']) && (string)$query['type'] !== '0') {
            // TYPO3 page types are commonly used for non-page/API output.
            return $response;
        }

        $path = '/' . ltrim($request->getUri()->getPath(), '/');
        if ($path === '/typo3' || str_starts_with($path, '/typo3/')) {
            return $response;
        }
        if (!Loader::contentTypeIsHtml($response->getHeaderLine('Content-Type'))) {
            return $response;
        }

        $site = $request->getAttribute('site');
        if (!is_object($site) || !method_exists($site, 'getSettings')) {
            return $response;
        }
        $settings = $site->getSettings();
        if (!is_object($settings) || !method_exists($settings, 'get')) {
            return $response;
        }

        $enabled = filter_var($settings->get('hitstepsAnalytics.enabled', false), FILTER_VALIDATE_BOOLEAN);
        if (!$enabled) {
            return $response;
        }

        $configuredCode = $settings->get('hitstepsAnalytics.siteCode', '');
        $code = Loader::normalize($configuredCode);
        if ($code === null) {
            // Deliberately omit the configured value; it may contain a copied secret or typo.
            $this->logger->warning('Hitsteps Analytics is enabled but its site code is empty or invalid.');
            return $response;
        }

        $consentMode = $settings->get('hitstepsAnalytics.consentMode', 'none');
        $consentValue = $settings->get('hitstepsAnalytics.consentValue', '');
        $consentMode = is_string($consentMode) ? $consentMode : 'none';
        $consentValue = is_string($consentValue) ? $consentValue : '';

        $original = (string)$response->getBody();
        [$rewritten, $reason] = Loader::inject($original, $code, $consentMode, $consentValue);
        if ($rewritten === $original) {
            if ($reason === 'invalid_consent_config') {
                $this->logger->warning('Hitsteps Analytics consent mode is invalid or missing its category/service name.');
            }
            if ($reason === 'no_head') {
                $this->logger->debug('Hitsteps Analytics skipped an HTML response without a closing head tag.');
            }
            return $response;
        }

        $body = new Stream('php://temp', 'r+');
        $body->write($rewritten);
        $body->rewind();
        return $response->withBody($body);
    }
}
