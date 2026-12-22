<?php

namespace App\Mcp\Resources;

use App\Mcp\Guards\McpAbilityGuard;
use Illuminate\Support\Facades\Schema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Attributes\MimeType;
use Laravel\Mcp\Server\Attributes\Uri;
use Laravel\Mcp\Server\Resource;

#[Uri('cms://schema/database')]
#[MimeType('text/markdown')]
#[Description('Content database schema — table names, columns, types, and defaults for CMS content models. Requires mcp.admin or developer mcp.theme.write ability.')]
class DatabaseSchemaResource extends Resource
{
    /**
     * Security-sensitive authentication, token, session, secret, and queue tables redacted from MCP schema exports.
     *
     * @var array<int, string>
     */
    protected const REDACTED_TABLES = [
        'api_tokens',
        'cache',
        'cache_locks',
        'failed_jobs',
        'job_batches',
        'jobs',
        'password_reset_tokens',
        'permission_role',
        'permissions',
        'role_user',
        'roles',
        'sessions',
        'users',
        'webhook_deliveries',
        'webhooks',
    ];

    public function handle(Request $request): Response
    {
        McpAbilityGuard::authorizeAny(['mcp.admin', 'mcp.theme.write']);

        $tables = Schema::getTableListing();

        $output = "# CTI CMS — Database Schema\n\n";

        foreach ($tables as $table) {
            $rawName = is_string($table) ? $table : (string) (is_array($table) ? reset($table) : array_values((array) $table)[0]);
            $tableName = str_contains($rawName, '.') ? substr($rawName, strrpos($rawName, '.') + 1) : $rawName;

            if (in_array(strtolower($tableName), self::REDACTED_TABLES, true)) {
                continue;
            }

            $output .= "## `{$tableName}`\n\n";

            try {
                $columns = Schema::getColumns($tableName);
            } catch (\Throwable) {
                $output .= "_Could not inspect columns._\n\n";

                continue;
            }

            $output .= "| Column | Type | Nullable | Default |\n";
            $output .= "|--------|------|----------|----------|\n";

            foreach ($columns as $column) {
                $nullable = ! empty($column['nullable']) ? 'YES' : 'NO';
                $default = $column['default'] ?? 'NULL';
                $output .= "| `{$column['name']}` | {$column['type']} | {$nullable} | {$default} |\n";
            }

            $output .= "\n";
        }

        return Response::text($output);
    }
}
