<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Spatie\Sitemap\SitemapGenerator;

class SystemController extends Controller
{
    public function serverStatus(Request $request)
    {
        if (!$this->isAdmin($request)) {
            return response()->json(['result' => false, 'message' => 'Unauthorized'], 403);
        }

        $mysqlVersion = 'Unknown';
        $mysqlRequired = '8.0';
        $mysqlOk = false;
        try {
            $results = DB::select('select version() as v');
            $mysqlVersion = $results[0]->v ?? 'Unknown';
            $parts = explode('-', $mysqlVersion);
            if (isset($parts[1]) && stripos($parts[1], 'MariaDB') !== false) {
                $mysqlRequired = '10.3';
            }
            $mysqlOk = floatval($parts[0]) >= floatval($mysqlRequired);
        } catch (Exception $e) {
            $mysqlVersion = 'Unavailable';
        }

        $phpVersion = phpversion();
        $memoryLimit = ini_get('memory_limit');
        $memoryBytes = $this->iniToBytes($memoryLimit);

        $iniChecks = [
            $this->boolIni('file_uploads', true, 'On'),
            $this->numIni('max_file_uploads', 20, (string) ini_get('max_file_uploads'), '20+'),
            $this->sizeIni('upload_max_filesize', 128, '128M+'),
            $this->sizeIni('post_max_size', 128, '128M+'),
            $this->boolIni('allow_url_fopen', true, 'On'),
            $this->numIni('max_execution_time', 600, ini_get('max_execution_time') == '-1' ? 'Unlimited' : (string) ini_get('max_execution_time'), '600+', true),
            $this->numIni('max_input_time', 120, ini_get('max_input_time') == '-1' ? 'Unlimited' : (string) ini_get('max_input_time'), '120+', true),
            $this->numIni('max_input_vars', 1000, (string) ini_get('max_input_vars'), '1000+'),
            [
                'name' => 'memory_limit',
                'current' => $memoryLimit == '-1' ? 'Unlimited' : $memoryLimit,
                'required' => '256M+',
                'ok' => $memoryLimit == '-1' || $memoryBytes >= 256 * 1024 * 1024,
            ],
        ];

        $requiredExtensions = ['bcmath', 'ctype', 'json', 'mbstring', 'zip', 'zlib', 'openssl', 'tokenizer', 'xml', 'dom', 'curl', 'fileinfo', 'gd', 'pdo_mysql'];
        $loaded = get_loaded_extensions();
        $extensions = array_map(fn ($ext) => [
            'name' => $ext,
            'ok' => in_array($ext, $loaded, true),
        ], $requiredExtensions);

        $paths = ['.env', 'public', 'app/Providers', 'app/Http/Controllers', 'storage', 'resources/views'];
        $permissions = array_map(fn ($path) => [
            'path' => $path,
            'ok' => is_writable(base_path($path)),
        ], $paths);

        $serverOk = floatval($phpVersion) >= 8.2 && $mysqlOk;
        $iniOk = collect($iniChecks)->every(fn ($i) => $i['ok']);
        $extOk = collect($extensions)->every(fn ($i) => $i['ok']);
        $permOk = collect($permissions)->every(fn ($i) => $i['ok']);

        return response()->json([
            'result' => true,
            'data' => [
                'summary' => [
                    'php_ok' => floatval($phpVersion) >= 8.2,
                    'mysql_ok' => $mysqlOk,
                    'ini_ok' => $iniOk,
                    'extensions_ok' => $extOk,
                    'permissions_ok' => $permOk,
                    'overall_ok' => $serverOk && $iniOk && $extOk && $permOk,
                ],
                'server' => [
                    [
                        'name' => 'PHP version',
                        'current' => $phpVersion,
                        'required' => '8.2+',
                        'ok' => floatval($phpVersion) >= 8.2,
                    ],
                    [
                        'name' => 'MySQL / MariaDB',
                        'current' => $mysqlVersion,
                        'required' => $mysqlRequired . '+',
                        'ok' => $mysqlOk,
                    ],
                ],
                'ini' => $iniChecks,
                'extensions' => $extensions,
                'permissions' => $permissions,
                'meta' => [
                    'app_env' => config('app.env'),
                    'app_debug' => (bool) config('app.debug'),
                    'timezone' => config('app.timezone'),
                    'laravel' => app()->version(),
                    'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? php_sapi_name(),
                ],
            ],
        ]);
    }

    public function sitemapIndex(Request $request)
    {
        if (!$this->isAdmin($request)) {
            return response()->json(['result' => false, 'message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'result' => true,
            'data' => [
                'current_version' => get_setting('current_version'),
                'files' => $this->listSitemapFiles(),
            ],
        ]);
    }

    public function sitemapGenerate(Request $request)
    {
        if (!$this->isAdmin($request)) {
            return response()->json(['result' => false, 'message' => 'Unauthorized'], 403);
        }

        try {
            Artisan::call('optimize:clear');
            $filename = 'sitemap_' . date('YmdHis') . '.xml';
            $baseUrl = URL('/');

            SitemapGenerator::create($baseUrl)->getSitemap()->writeToDisk('public', $filename, true);

            if (Storage::disk('public')->missing($filename)) {
                return response()->json(['result' => false, 'message' => 'Sitemap generation failed'], 500);
            }

            return response()->json([
                'result' => true,
                'message' => 'Sitemap generated successfully',
                'data' => [
                    'file' => $this->fileMeta($filename),
                    'files' => $this->listSitemapFiles(),
                    'download_url' => url('/api/admin/system/sitemap/download') . '?file_name=' . urlencode($filename),
                ],
            ]);
        } catch (Exception $e) {
            return response()->json([
                'result' => false,
                'message' => $e->getMessage() ?: 'Sitemap generation failed',
            ], 500);
        }
    }

    public function sitemapDelete(Request $request)
    {
        if (!$this->isAdmin($request)) {
            return response()->json(['result' => false, 'message' => 'Unauthorized'], 403);
        }

        $file = $request->input('file_name');
        if (!$file || !$this->isSafeSitemapName($file)) {
            return response()->json(['result' => false, 'message' => 'Invalid file'], 422);
        }

        if (!Storage::disk('public')->exists($file)) {
            return response()->json(['result' => false, 'message' => 'File not found'], 404);
        }

        Storage::disk('public')->delete($file);

        return response()->json([
            'result' => true,
            'message' => 'File deleted successfully',
            'data' => ['files' => $this->listSitemapFiles()],
        ]);
    }

    public function sitemapDownload(Request $request)
    {
        if (!$this->isAdmin($request)) {
            return response()->json(['result' => false, 'message' => 'Unauthorized'], 403);
        }

        $file = $request->input('file_name') ?: $request->query('file_name');
        if (!$file || !$this->isSafeSitemapName($file) || !Storage::disk('public')->exists($file)) {
            return response()->json(['result' => false, 'message' => 'File not found'], 404);
        }

        return Storage::disk('public')->download($file);
    }

    protected function isAdmin(Request $request): bool
    {
        $user = $request->user();

        return $user && in_array($user->user_type, ['admin', 'staff'], true);
    }

    protected function listSitemapFiles(): array
    {
        $files = collect(Storage::disk('public')->allFiles())
            ->filter(fn ($file) => preg_match('/(^|\/)sitemap[^\/]*\.xml$/i', $file))
            ->sort()
            ->values();

        return $files->map(fn ($file) => $this->fileMeta($file))->all();
    }

    protected function fileMeta(string $file): array
    {
        $size = Storage::disk('public')->size($file);
        $modified = Storage::disk('public')->lastModified($file);

        return [
            'file_name' => $file,
            'file_size' => number_format($size / 1024, 2) . ' KB',
            'last_modified' => Carbon::createFromTimestamp($modified)->format('d-m-Y h:i:s'),
            'mime_type' => Storage::disk('public')->mimeType($file) ?: 'application/xml',
            'url' => Storage::disk('public')->url($file),
        ];
    }

    protected function isSafeSitemapName(string $file): bool
    {
        return (bool) preg_match('/^[\w\-\/]+\.xml$/i', $file)
            && !str_contains($file, '..')
            && preg_match('/sitemap/i', $file);
    }

    protected function boolIni(string $key, bool $wantOn, string $required): array
    {
        $current = ini_get($key) == 1;

        return [
            'name' => $key,
            'current' => $current ? 'On' : 'Off',
            'required' => $required,
            'ok' => $current === $wantOn,
        ];
    }

    protected function numIni(string $key, $min, string $currentLabel, string $required, bool $allowUnlimited = false): array
    {
        $raw = ini_get($key);
        $ok = ($allowUnlimited && (string) $raw === '-1') || floatval($raw) >= floatval($min);

        return [
            'name' => $key,
            'current' => $currentLabel,
            'required' => $required,
            'ok' => $ok,
        ];
    }

    protected function sizeIni(string $key, int $minMb, string $required): array
    {
        $raw = ini_get($key);
        $num = floatval(str_replace(['M', 'G', 'K'], '', $raw));
        if (stripos($raw, 'G') !== false) {
            $num *= 1024;
        }

        return [
            'name' => $key,
            'current' => $raw,
            'required' => $required,
            'ok' => $num >= $minMb,
        ];
    }

    protected function iniToBytes($val): int
    {
        if ($val === '-1' || $val === false || $val === null) {
            return PHP_INT_MAX;
        }
        if (!preg_match('/^(\d+)(.)$/', (string) $val, $m)) {
            return (int) $val;
        }
        $n = (int) $m[1];
        return match (strtoupper($m[2])) {
            'G' => $n * 1024 * 1024 * 1024,
            'M' => $n * 1024 * 1024,
            'K' => $n * 1024,
            default => $n,
        };
    }
}
