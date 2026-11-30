<?php

namespace App\Http\Controllers\Api\Admin\Concerns;

use App\Models\BusinessSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

trait SetupApiHelpers
{
    protected function assertAdmin(Request $request)
    {
        $user = $request->user();
        if (!$user || !in_array($user->user_type, ['admin', 'staff'], true)) {
            return response()->json(['result' => false, 'message' => 'Unauthorized'], 403);
        }

        return null;
    }

    protected function overWriteEnvFile($type, $val)
    {
        if (env('DEMO_MODE') == 'On') {
            return;
        }

        $path = base_path('.env');
        if (!file_exists($path)) {
            return;
        }

        $clean = str_replace('"', '', trim((string) $val));
        $content = file_get_contents($path);
        $line = $type . '="' . $clean . '"';
        $pattern = '/^' . preg_quote($type, '/') . '=.*$/m';

        if (preg_match($pattern, $content)) {
            $content = preg_replace($pattern, $line, $content);
        } else {
            $content = rtrim($content) . "\r\n" . $line . "\r\n";
        }

        file_put_contents($path, $content);

        // Keep runtime env() / config in sync for this process (immutable Dotenv otherwise stale).
        putenv($type . '=' . $clean);
        $_ENV[$type] = $clean;
        $_SERVER[$type] = $clean;
    }

  /**
     * @param  array<int, string>  $keys
     * @return array<string, mixed>
     */
    protected function getEnv(array $keys): array
    {
        $data = [];
        foreach ($keys as $key) {
            $data[$key] = env($key);
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $pairs
     */
    protected function setEnvMany(array $pairs): void
    {
        foreach ($pairs as $type => $val) {
            if ($val !== null) {
                $this->overWriteEnvFile($type, (string) $val);
            }
        }
    }

    /**
     * @param  array<int, string>  $types
     * @return array<string, mixed>
     */
    protected function getBs(array $types): array
    {
        $data = [];
        foreach ($types as $type) {
            $data[$type] = get_setting($type);
        }

        return $data;
    }

    protected function setBs(string $type, $value, ?string $lang = null): void
    {
        $q = BusinessSetting::where('type', $type);
        if ($lang !== null) {
            $q->where('lang', $lang);
        }
        $business_settings = $q->first();
        if ($business_settings != null) {
            $business_settings->value = is_array($value) ? json_encode($value) : $value;
            $business_settings->save();
        } else {
            $business_settings = new BusinessSetting();
            $business_settings->type = $type;
            $business_settings->value = is_array($value) ? json_encode($value) : $value;
            $business_settings->lang = $lang;
            $business_settings->save();
        }

        if (function_exists('refresh_business_settings_cache')) {
            refresh_business_settings_cache();
        } else {
            Cache::forget('business_settings');
            Cache::forget('system_default_currency');
        }
    }

    /**
     * @param  array<string, mixed>  $requestData
     */
    protected function setBsToggle(string $type, array $requestData, $enabled = 1): void
    {
        $value = !empty($requestData[$type]) ? $enabled : 0;
        $this->setBs($type, $value);
    }

    protected function clearCache(): void
    {
        Artisan::call('cache:clear');
    }

    protected function tableHasColumn(string $table, string $column): bool
    {
        try {
            return Schema::hasColumn($table, $column);
        } catch (\Throwable $e) {
            return false;
        }
    }

    protected function ok($data = null, string $message = '', int $status = 200)
    {
        $payload = ['result' => true];
        if ($message !== '') {
            $payload['message'] = $message;
        }
        if ($data !== null) {
            $payload['data'] = $data;
        }

        return response()->json($payload, $status);
    }

    protected function fail(string $message, int $status = 422, $data = null)
    {
        $payload = ['result' => false, 'message' => $message];
        if ($data !== null) {
            $payload['data'] = $data;
        }

        return response()->json($payload, $status);
    }
}