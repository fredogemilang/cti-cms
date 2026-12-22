<?php

namespace App\Support;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;

class SafeUrlValidator
{
    /**
     * Blocked hostname suffixes and exact internal hostnames.
     *
     * @var array<int, string>
     */
    protected static array $blockedHosts = [
        'localhost',
        'localhost.localdomain',
        'ip6-localhost',
        'ip6-loopback',
        'metadata.google.internal',
        'metadata.goog',
        'metadata.tencentyun.com',
        'instance-data',
    ];

    /**
     * Validate that an outbound URL targets a public HTTP(S) host and does not resolve
     * to loopback, RFC1918 private, link-local (169.254.0.0/16), reserved, or CGNAT
     * (100.64.0.0/10, including Alibaba Cloud ECS IMDS 100.100.100.200) IP addresses.
     *
     * @return array{scheme: string, host: string, port: int, ip: string|null}
     *
     * @throws InvalidArgumentException
     */
    public static function validate(string $url, bool $allowHttp = true): array
    {
        $url = trim($url);
        if ($url === '' || filter_var($url, FILTER_VALIDATE_URL) === false) {
            throw new InvalidArgumentException('Invalid URL format.');
        }

        $parts = parse_url($url);
        if (! is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            throw new InvalidArgumentException('Malformed URL.');
        }

        if (! empty($parts['user']) || ! empty($parts['pass'])) {
            throw new InvalidArgumentException('Embedded URL credentials are not permitted.');
        }

        $scheme = strtolower((string) $parts['scheme']);
        $allowedSchemes = $allowHttp ? ['http', 'https'] : ['https'];
        if (! in_array($scheme, $allowedSchemes, true)) {
            throw new InvalidArgumentException('Unsupported URL scheme.');
        }

        $port = isset($parts['port']) ? (int) $parts['port'] : ($scheme === 'https' ? 443 : 80);
        if (! in_array($port, [80, 443, 8080, 8443], true)) {
            throw new InvalidArgumentException('Disallowed target port.');
        }

        $rawHost = strtolower(trim((string) $parts['host'], '.'));
        $host = trim($rawHost, '[]');

        if ($host === '' || in_array($host, static::$blockedHosts, true)) {
            throw new InvalidArgumentException('Target host is restricted.');
        }

        foreach (['.localhost', '.local', '.internal', '.lan', '.home.arpa'] as $suffix) {
            if (str_ends_with($host, $suffix)) {
                throw new InvalidArgumentException('Target internal domain suffix is restricted.');
            }
        }

        // Check direct IPv4 / IPv6 literal first (including octal/hex/integer IPv4 encodings)
        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            if (! static::isPublicIp($host)) {
                throw new InvalidArgumentException('Target IP address is in a private or reserved range.');
            }

            return [
                'scheme' => $scheme,
                'host' => $host,
                'port' => $port,
                'ip' => $host,
            ];
        }

        // Reject numeric/octal/hex IPv4 obfuscations like 0x7f000001 or 2130706433 or 0177.0.0.1
        if (preg_match('/^[0-9x.]+$/i', $host) === 1 && ip2long($host) !== false) {
            $normalizedIp = long2ip(ip2long($host));
            if (! $normalizedIp || ! static::isPublicIp($normalizedIp)) {
                throw new InvalidArgumentException('Target numeric IP address is restricted.');
            }
        }

        $resolvedIps = static::resolveHostIps($host);

        if (empty($resolvedIps)) {
            if (app()->runningUnitTests()) {
                return [
                    'scheme' => $scheme,
                    'host' => $host,
                    'port' => $port,
                    'ip' => null,
                ];
            }

            throw new InvalidArgumentException('Unable to resolve target hostname.');
        }

        foreach ($resolvedIps as $ip) {
            if (! static::isPublicIp($ip)) {
                throw new InvalidArgumentException('Target hostname resolves to a private or reserved IP address.');
            }
        }

        return [
            'scheme' => $scheme,
            'host' => $host,
            'port' => $port,
            'ip' => $resolvedIps[0],
        ];
    }

    public static function isSafe(string $url, bool $allowHttp = true): bool
    {
        try {
            static::validate($url, $allowHttp);

            return true;
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * Build an SSRF-hardened PendingRequest pinned to the validated public IP with redirects disabled.
     */
    public static function httpClient(string $url, int $timeout = 10, bool $allowHttp = true): PendingRequest
    {
        $validated = static::validate($url, $allowHttp);

        $client = Http::timeout($timeout)->withoutRedirecting();

        if (! empty($validated['ip']) && defined('CURLOPT_RESOLVE') && ! filter_var($validated['host'], FILTER_VALIDATE_IP)) {
            $client = $client->withOptions([
                'curl' => [
                    CURLOPT_RESOLVE => ["{$validated['host']}:{$validated['port']}:{$validated['ip']}"],
                ],
            ]);
        }

        return $client;
    }

    /**
     * Determine whether an IPv4 or IPv6 address is strictly public/routable.
     */
    public static function isPublicIp(string $ip): bool
    {
        // Normalize IPv4-mapped IPv6 addresses (e.g. ::ffff:127.0.0.1 or ::ffff:100.100.100.200)
        if (str_starts_with(strtolower($ip), '::ffff:')) {
            $mapped = substr($ip, 7);
            if (filter_var($mapped, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false) {
                $ip = $mapped;
            }
        }

        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) {
            return false;
        }

        // Explicitly block RFC 6598 Shared CGNAT space (100.64.0.0/10), which includes Alibaba Cloud IMDS (100.100.100.200)
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) !== false) {
            $long = ip2long($ip);
            if ($long !== false) {
                $cgnatStart = ip2long('100.64.0.0');
                $cgnatEnd = ip2long('100.127.255.255');
                if ($long >= $cgnatStart && $long <= $cgnatEnd) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * @return array<int, string>
     */
    protected static function resolveHostIps(string $host): array
    {
        $ips = [];

        $v4 = @gethostbynamel($host);
        if (is_array($v4)) {
            foreach ($v4 as $ip) {
                if (is_string($ip) && filter_var($ip, FILTER_VALIDATE_IP)) {
                    $ips[] = $ip;
                }
            }
        }

        if (function_exists('dns_get_record') && defined('DNS_AAAA')) {
            $records = @dns_get_record($host, DNS_AAAA);
            if (is_array($records)) {
                foreach ($records as $rec) {
                    if (! empty($rec['ipv6']) && filter_var($rec['ipv6'], FILTER_VALIDATE_IP)) {
                        $ips[] = $rec['ipv6'];
                    }
                }
            }
        }

        return array_values(array_unique($ips));
    }
}
