<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Admin\Concerns\SetupApiHelpers;
use App\Http\Controllers\Controller;
use App\Models\AppTranslation;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Language;
use App\Models\PickupPoint;
use App\Models\PickupPointTranslation;
use App\Models\Tax;
use App\Models\Translation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Stichoza\GoogleTranslate\GoogleTranslate;

class SetupApiController extends Controller
{
    use SetupApiHelpers;

  /**
     * Languages
     */
    public function languagesIndex(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $q = Language::query()->orderBy('id');
        if ($search = $request->query('search')) {
            $q->where(function ($inner) use ($search) {
                $inner->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('app_lang_code', 'like', "%{$search}%");
            });
        }
        $items = $q->paginate((int) $request->query('per_page', 15));

        return response()->json([
            'result' => true,
            'data' => $items,
            'meta' => [
                'default_language' => env('DEFAULT_LANGUAGE'),
                'all_languages' => Language::orderBy('name')->get(['id', 'name', 'code', 'status']),
            ],
        ]);
    }

    public function languageStore(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:languages,code',
            'app_lang_code' => 'required|string|max:20',
        ]);

        if (Language::where('code', $data['code'])->exists()) {
            return $this->fail('This code is already used for another language');
        }

        $language = Language::create($data);
        Cache::forget('app.languages');

        return $this->ok($language, 'Language has been inserted successfully', 201);
    }

    public function languageUpdate(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $language = Language::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => ['required', 'string', 'max:20', Rule::unique('languages', 'code')->ignore($language->id)],
            'app_lang_code' => 'required|string|max:20',
        ]);

        if (env('DEFAULT_LANGUAGE') == $language->code && env('DEFAULT_LANGUAGE') != $data['code']) {
            return $this->fail('Default language code cannot be edited');
        }
        if ($language->code === 'en' && $data['code'] !== 'en') {
            return $this->fail('English language code cannot be edited');
        }

        $language->fill($data)->save();
        Cache::forget('app.languages');

        return $this->ok($language, 'Language has been updated successfully');
    }

    public function languageDestroy(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $language = Language::findOrFail($id);
        if (env('DEFAULT_LANGUAGE') == $language->code) {
            return $this->fail('Default language cannot be deleted');
        }
        if ($language->code === 'en') {
            return $this->fail('English language cannot be deleted');
        }

        $language->delete();
        Cache::forget('app.languages');

        return $this->ok(null, 'Language has been deleted successfully');
    }

    public function languageStatus(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $status = filter_var($request->input('status'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        if ($status === null && in_array($request->input('status'), [0, 1, '0', '1'], true)) {
            $status = (int) $request->input('status') === 1;
        }
        if ($status === null) {
            return $this->fail('Status is required');
        }

        $language = Language::findOrFail($id);

        if ($language->code == env('DEFAULT_LANGUAGE') && !$status) {
            return $this->fail('Default language cannot be inactive');
        }

        $language->status = $status ? 1 : 0;
        $language->save();
        Cache::forget('app.languages');

        return $this->ok($language->fresh(), 'Status updated successfully');
    }

    public function languageRtl(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $rtl = filter_var($request->input('rtl', $request->input('status')), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        if ($rtl === null && in_array($request->input('rtl', $request->input('status')), [0, 1, '0', '1'], true)) {
            $rtl = (int) $request->input('rtl', $request->input('status')) === 1;
        }
        if ($rtl === null) {
            return $this->fail('RTL value is required');
        }

        $language = Language::findOrFail($id);
        $language->rtl = $rtl ? 1 : 0;
        $language->save();
        Cache::forget('app.languages');

        return $this->ok($language->fresh(), 'RTL status updated successfully');
    }

    public function setDefaultLanguage(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate(['code' => 'required|string|exists:languages,code']);
        $language = Language::where('code', $data['code'])->firstOrFail();
        if (!(int) $language->status) {
            return $this->fail('Selected language is inactive');
        }

        $this->overWriteEnvFile('DEFAULT_LANGUAGE', $data['code']);
        config(['app.locale' => $data['code']]);
        $request->session()->put('locale', $data['code']);
        $request->session()->put('langcode', $language->app_lang_code ?: $language->code);
        app()->setLocale($data['code']);
        $this->clearCache();
        Cache::forget('app.languages');

        return $this->ok([
            'code' => $data['code'],
            'default_language' => $data['code'],
            'locale' => $data['code'],
            'rtl' => (int) $language->rtl === 1,
        ], 'Default language updated successfully');
    }

    public function languageTranslationsIndex(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $language = Language::findOrFail($id);
        $search = trim((string) $request->query('search', ''));

        $keys = Translation::where('lang', 'en');
        if ($search !== '') {
            $normalized = preg_replace('/[^A-Za-z0-9\_]/', '', str_replace(' ', '_', strtolower($search)));
            $keys->where(function ($q) use ($search, $normalized) {
                $q->where('lang_key', 'like', "%{$search}%")
                    ->orWhere('lang_value', 'like', "%{$search}%");
                if ($normalized) {
                    $q->orWhere('lang_key', 'like', "%{$normalized}%");
                }
            });
        }

        $pager = $keys->orderBy('id')->paginate((int) $request->query('per_page', 50));
        $pageKeys = collect($pager->items())->pluck('lang_key')->all();
        $translated = Translation::where('lang', $language->code)
            ->whereIn('lang_key', $pageKeys)
            ->pluck('lang_value', 'lang_key');

        $rows = collect($pager->items())->map(function ($row) use ($translated) {
            return [
                'id' => $row->id,
                'lang_key' => $row->lang_key,
                'english' => $row->lang_value,
                'value' => $translated[$row->lang_key] ?? '',
            ];
        })->values();

        return response()->json([
            'result' => true,
            'data' => [
                'language' => $language,
                'rows' => $rows,
                'pagination' => [
                    'current_page' => $pager->currentPage(),
                    'last_page' => $pager->lastPage(),
                    'per_page' => $pager->perPage(),
                    'total' => $pager->total(),
                    'from' => $pager->firstItem(),
                    'to' => $pager->lastItem(),
                ],
            ],
        ]);
    }

    public function languageTranslationsStore(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $language = Language::findOrFail($id);
        $data = $request->validate([
            'values' => 'required|array',
        ]);

        foreach ($data['values'] as $key => $value) {
            Translation::updateOrCreate(
                ['lang' => $language->code, 'lang_key' => (string) $key],
                ['lang_value' => (string) ($value ?? '')]
            );
        }

        Cache::forget('translations-' . $language->code);

        return $this->ok(null, 'Translations updated for ' . $language->name);
    }

    public function languageTranslationsGoogle(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        try {
            $language = Language::findOrFail($id);
            $values = Translation::where('lang', 'en')->get();
            $targetLang = $language->app_lang_code ?: $language->code;
            $done = 0;

            foreach ($values as $value) {
                $existing = Translation::where('lang', $language->code)
                    ->where('lang_key', $value->lang_key)
                    ->first();

                if ($existing && filled($existing->lang_value)) {
                    continue;
                }

                $tr = new GoogleTranslate();
                $translatedText = $tr->setSource('en')->setTarget($targetLang)->translate((string) $value->lang_value);
                if (!$translatedText) {
                    continue;
                }

                Translation::updateOrCreate(
                    ['lang' => $language->code, 'lang_key' => $value->lang_key],
                    ['lang_value' => $translatedText]
                );
                $done++;
            }

            Cache::forget('translations-' . $language->code);

            return $this->ok(['translated' => $done], 'Google Translate finished for ' . $language->name . " ({$done} keys).");
        } catch (\Throwable $e) {
            return $this->fail('Google Translate failed: ' . $e->getMessage(), 500);
        }
    }

    public function languageTranslationsSync(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $language = Language::findOrFail($id);
        $values = Translation::where('lang', $language->code)->get();
        foreach ($values as $value) {
            AppTranslation::updateOrCreate(
                ['lang' => $language->app_lang_code, 'lang_key' => $value->lang_key . '_ucf'],
                ['lang_value' => $value->lang_value]
            );
        }

        return $this->ok(['synced' => $values->count()], 'App translations synced for ' . $language->name);
    }

    public function languageTranslationsExportArb(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $language = Language::findOrFail($id);
        $filename = "app_{$language->app_lang_code}.arb";
        $contents = AppTranslation::where('lang', $language->app_lang_code)->pluck('lang_value', 'lang_key')->toJson(JSON_UNESCAPED_UNICODE);

        return response()->streamDownload(function () use ($contents) {
            echo $contents;
        }, $filename, ['Content-Type' => 'application/json']);
    }

    /**
     * Currency
     */
    public function currenciesIndex(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $q = Currency::orderByDesc('created_at');
        if ($search = $request->query('search')) {
            $q->where(function ($inner) use ($search) {
                $inner->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('symbol', 'like', "%{$search}%");
            });
        }
        $items = $q->paginate((int) $request->query('per_page', 15));

        return response()->json([
            'result' => true,
            'data' => $items,
            'meta' => [
                'settings' => $this->getBs(['system_default_currency', 'symbol_format', 'decimal_separator', 'no_of_decimals']),
                'active_currencies' => Currency::where('status', 1)->orderBy('name')->get(['id', 'name', 'code', 'symbol', 'status']),
                'all_currencies' => Currency::orderBy('name')->get(['id', 'name', 'code', 'symbol', 'status']),
                'default_language' => env('DEFAULT_LANGUAGE'),
            ],
        ]);
    }

    public function currencyStore(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'symbol' => 'required|string|max:20',
            'code' => 'required|string|max:20|unique:currencies,code',
            'exchange_rate' => 'required|numeric|min:0',
        ]);

        $currency = Currency::create(array_merge($data, ['status' => 0]));

        return $this->ok($currency, 'Currency created successfully', 201);
    }

    public function currencyUpdate(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $currency = Currency::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'symbol' => 'required|string|max:20',
            'code' => ['required', 'string', 'max:20', Rule::unique('currencies', 'code')->ignore($currency->id)],
            'exchange_rate' => 'required|numeric|min:0',
        ]);

        $currency->fill($data)->save();

        return $this->ok($currency, 'Currency updated successfully');
    }

    public function currencyStatus(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $status = filter_var($request->input('status'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        if ($status === null && in_array($request->input('status'), [0, 1, '0', '1'], true)) {
            $status = (int) $request->input('status') === 1;
        }
        if ($status === null) {
            return $this->fail('Status is required');
        }

        $currency = Currency::findOrFail($id);

        if (!$status && get_setting('system_default_currency') == $currency->id) {
            return $this->fail('System default currency cannot be deactivated');
        }

        $currency->status = $status ? 1 : 0;
        $currency->save();

        return $this->ok($currency->fresh(), 'Currency status updated');
    }

    public function currencySettingsUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'system_default_currency' => 'nullable|integer|exists:currencies,id',
            'symbol_format' => 'nullable|integer|in:1,2,3,4',
            'decimal_separator' => 'nullable|integer|in:1,2',
            'no_of_decimals' => 'nullable|integer|in:0,1,2,3',
        ]);

        foreach ($data as $type => $value) {
            if ($value !== null) {
                $this->setBs($type, $value);
            }
        }

        if (!empty($data['system_default_currency'])) {
            $defaultCurrency = Currency::find($data['system_default_currency']);
            if ($defaultCurrency && !(int) $defaultCurrency->status) {
                $defaultCurrency->status = 1;
                $defaultCurrency->save();
            }
        }

        $this->clearCache();
        if (function_exists('refresh_business_settings_cache')) {
            refresh_business_settings_cache();
        }

        return $this->ok($this->getBs(['system_default_currency', 'symbol_format', 'decimal_separator', 'no_of_decimals']), 'Currency settings updated');
    }

    /**
     * Tax
     */
    public function taxesIndex(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $items = Tax::orderByDesc('created_at')->paginate((int) $request->query('per_page', 15));

        return $this->ok($items);
    }

    public function taxStore(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate(['name' => 'required|string|max:255']);
        $tax = Tax::create(['name' => $data['name']]);

        return $this->ok($tax, 'Tax has been inserted successfully', 201);
    }

    public function taxUpdate(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $tax = Tax::findOrFail($id);
        $data = $request->validate(['name' => 'required|string|max:255']);
        $tax->name = $data['name'];
        $tax->save();

        return $this->ok($tax, 'Tax has been updated successfully');
    }

    public function taxDestroy(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $tax = Tax::findOrFail($id);
        $tax->product_taxes()->delete();
        $tax->delete();

        return $this->ok(null, 'Tax has been deleted successfully');
    }

    public function taxStatus(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $tax = Tax::findOrFail($id);
        $tax->tax_status = $tax->tax_status == 1 ? 0 : 1;
        $tax->save();

        return $this->ok($tax, 'Tax status updated');
    }

    /**
     * Pickup points
     */
    public function pickupIndex(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $q = PickupPoint::orderByDesc('created_at');
        if ($search = $request->query('search')) {
            $q->where('name', 'like', "%{$search}%");
        }
        $items = $q->paginate((int) $request->query('per_page', 15));
        $staffs = \App\Models\Staff::with('user:id,name,email')->orderByDesc('id')->get(['id', 'user_id']);

        return response()->json([
            'result' => true,
            'data' => $items,
            'meta' => [
                'staffs' => $staffs->map(fn ($s) => [
                    'id' => $s->id,
                    'name' => $s->user->name ?? ('Staff #'.$s->id),
                    'email' => $s->user->email ?? null,
                ]),
            ],
        ]);
    }

    public function pickupStore(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'nullable|string|max:50',
            'pick_up_status' => 'nullable|integer',
            'staff_id' => 'nullable|integer|exists:staff,id',
        ]);

        $pickup_point = PickupPoint::create($data);
        $lang = env('DEFAULT_LANGUAGE', 'en');
        PickupPointTranslation::updateOrCreate(
            ['lang' => $lang, 'pickup_point_id' => $pickup_point->id],
            ['name' => $data['name'], 'address' => $data['address']]
        );

        return $this->ok($pickup_point->fresh(), 'Pickup point created', 201);
    }

    public function pickupUpdate(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $pickup_point = PickupPoint::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'nullable|string|max:50',
            'pick_up_status' => 'nullable|integer',
            'staff_id' => 'nullable|integer|exists:staff,id',
            'lang' => 'nullable|string|max:10',
        ]);

        $lang = $data['lang'] ?? env('DEFAULT_LANGUAGE', 'en');
        if ($lang === env('DEFAULT_LANGUAGE', 'en')) {
            $pickup_point->name = $data['name'];
            $pickup_point->address = $data['address'];
        }
        $pickup_point->phone = $data['phone'] ?? $pickup_point->phone;
        $pickup_point->pick_up_status = $data['pick_up_status'] ?? $pickup_point->pick_up_status;
        $pickup_point->staff_id = $data['staff_id'] ?? $pickup_point->staff_id;
        $pickup_point->save();

        PickupPointTranslation::updateOrCreate(
            ['lang' => $lang, 'pickup_point_id' => $pickup_point->id],
            ['name' => $data['name'], 'address' => $data['address']]
        );

        return $this->ok($pickup_point, 'Pickup point updated');
    }

    public function pickupDestroy(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $pickup_point = PickupPoint::findOrFail($id);
        $pickup_point->pickup_point_translations()->delete();
        $pickup_point->delete();

        return $this->ok(null, 'Pickup point deleted');
    }

    /**
     * SMTP
     */
    public function smtpShow(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $keys = ['MAIL_DRIVER', 'MAIL_HOST', 'MAIL_PORT', 'MAIL_USERNAME', 'MAIL_PASSWORD', 'MAIL_ENCRYPTION', 'MAIL_FROM_ADDRESS', 'MAIL_FROM_NAME'];

        return $this->ok($this->getEnv($keys));
    }

    public function smtpUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $keys = ['MAIL_DRIVER', 'MAIL_HOST', 'MAIL_PORT', 'MAIL_USERNAME', 'MAIL_PASSWORD', 'MAIL_ENCRYPTION', 'MAIL_FROM_ADDRESS', 'MAIL_FROM_NAME'];
        $pairs = [];
        foreach ($keys as $key) {
            if ($request->has($key)) {
                $pairs[$key] = $request->input($key);
            }
        }
        $this->setEnvMany($pairs);
        $this->clearCache();

        return $this->ok($this->getEnv($keys), 'SMTP settings updated');
    }

    public function smtpTest(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate(['email' => 'required|email']);

        try {
            Mail::raw('This is a test email.', function ($message) use ($data) {
                $message->to($data['email'])
                    ->subject('SMTP Test')
                    ->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
            });
        } catch (\Throwable $e) {
            return $this->fail($e->getMessage() ?: 'Failed to send test email', 500);
        }

        return $this->ok(null, 'An email has been sent.');
    }

    /**
     * Order configuration
     */
    public function orderShow(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        return $this->ok($this->getBs(['minimum_order_amount_check', 'minimum_order_amount']));
    }

    public function orderUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $this->setBsToggle('minimum_order_amount_check', $request->all(), 1);
        if ($request->has('minimum_order_amount')) {
            $this->setBs('minimum_order_amount', $request->input('minimum_order_amount'));
        }
        $this->clearCache();

        return $this->ok($this->getBs(['minimum_order_amount_check', 'minimum_order_amount']), 'Order settings updated');
    }

    /**
     * Filesystem
     */
    public function filesystemShow(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $keys = [
            'AWS_ACCESS_KEY_ID', 'AWS_SECRET_ACCESS_KEY', 'AWS_DEFAULT_REGION', 'AWS_BUCKET', 'AWS_URL',
            'BACKBLAZE_ACCESS_KEY_ID', 'BACKBLAZE_SECRET_ACCESS_KEY', 'BACKBLAZE_DEFAULT_REGION', 'BACKBLAZE_BUCKET', 'BACKBLAZE_ENDPOINT', 'BACKBLAZE_URL',
            'CACHE_DRIVER', 'SESSION_DRIVER', 'REDIS_HOST', 'REDIS_PASSWORD', 'REDIS_PORT', 'FILESYSTEM_DRIVER',
        ];

        return $this->ok($this->getEnv($keys));
    }

    public function filesystemUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $allowed = [
            'AWS_ACCESS_KEY_ID', 'AWS_SECRET_ACCESS_KEY', 'AWS_DEFAULT_REGION', 'AWS_BUCKET', 'AWS_URL',
            'BACKBLAZE_ACCESS_KEY_ID', 'BACKBLAZE_SECRET_ACCESS_KEY', 'BACKBLAZE_DEFAULT_REGION', 'BACKBLAZE_BUCKET', 'BACKBLAZE_ENDPOINT', 'BACKBLAZE_URL',
            'CACHE_DRIVER', 'SESSION_DRIVER', 'REDIS_HOST', 'REDIS_PASSWORD', 'REDIS_PORT', 'FILESYSTEM_DRIVER',
        ];

        $pairs = [];
        foreach ($allowed as $key) {
            if ($request->has($key)) {
                $pairs[$key] = $request->input($key);
            }
        }
        $this->setEnvMany($pairs);
        $this->clearCache();

        return $this->ok($this->getEnv($allowed), 'Filesystem settings updated');
    }

    /**
     * Social login
     */
    public function socialLoginShow(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $envKeys = [
            'GOOGLE_CLIENT_ID', 'GOOGLE_CLIENT_SECRET',
            'FACEBOOK_CLIENT_ID', 'FACEBOOK_CLIENT_SECRET',
            'TWITTER_CLIENT_ID', 'TWITTER_CLIENT_SECRET',
            'SIGN_IN_WITH_APPLE_CLIENT_ID', 'SIGN_IN_WITH_APPLE_CLIENT_SECRET',
            'SIGN_IN_WITH_APPLE_LOGIN', 'SIGN_IN_WITH_APPLE_REDIRECT',
        ];
        $toggleKeys = ['google_login', 'facebook_login', 'twitter_login', 'apple_login'];

        return $this->ok([
            'env' => $this->getEnv($envKeys),
            'toggles' => $this->getBs($toggleKeys),
        ]);
    }

    public function socialLoginUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $envKeys = [
            'GOOGLE_CLIENT_ID', 'GOOGLE_CLIENT_SECRET',
            'FACEBOOK_CLIENT_ID', 'FACEBOOK_CLIENT_SECRET',
            'TWITTER_CLIENT_ID', 'TWITTER_CLIENT_SECRET',
            'SIGN_IN_WITH_APPLE_CLIENT_ID', 'SIGN_IN_WITH_APPLE_CLIENT_SECRET',
            'SIGN_IN_WITH_APPLE_LOGIN', 'SIGN_IN_WITH_APPLE_REDIRECT',
        ];
        $pairs = [];
        foreach ($envKeys as $key) {
            if ($request->has($key)) {
                $pairs[$key] = $request->input($key);
            }
        }
        $this->setEnvMany($pairs);

        foreach (['google_login', 'facebook_login', 'twitter_login', 'apple_login'] as $toggle) {
            if ($request->has($toggle)) {
                $this->setBsToggle($toggle, $request->all(), 1);
            }
        }
        $this->clearCache();

        return $this->ok($this->socialLoginShow($request)->getData(true)['data'], 'Social login settings updated');
    }

    public function facebookChatShow(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        return $this->ok(array_merge(
            $this->getBs(['facebook_chat']),
            $this->getEnv(['FACEBOOK_PAGE_ID'])
        ));
    }

    public function facebookChatUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $this->setBsToggle('facebook_chat', $request->all(), 1);
        if ($request->has('FACEBOOK_PAGE_ID')) {
            $this->overWriteEnvFile('FACEBOOK_PAGE_ID', $request->input('FACEBOOK_PAGE_ID'));
        }
        $this->clearCache();

        return $this->ok($this->facebookChatShow($request)->getData(true)['data'], 'Facebook chat updated');
    }

    public function whatsappShow(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        return $this->ok(array_merge(
            $this->getBs(['whatsapp_chat', 'whatsapp_order', 'whatsapp_order_seller_prods', 'order_messege_template']),
            $this->getEnv(['WHATSAPP_NUMBER'])
        ));
    }

    public function whatsappUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        foreach (['whatsapp_chat', 'whatsapp_order', 'whatsapp_order_seller_prods'] as $toggle) {
            if ($request->has($toggle)) {
                $this->setBsToggle($toggle, $request->all(), 1);
            }
        }
        if ($request->has('order_messege_template')) {
            $this->setBs('order_messege_template', $request->input('order_messege_template'));
        }
        if ($request->has('WHATSAPP_NUMBER')) {
            $this->overWriteEnvFile('WHATSAPP_NUMBER', $request->input('WHATSAPP_NUMBER'));
        }
        $this->clearCache();

        return $this->ok($this->whatsappShow($request)->getData(true)['data'], 'WhatsApp settings updated');
    }

    public function facebookCommentShow(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        return $this->ok(array_merge($this->getBs(['facebook_comment']), $this->getEnv([])));
    }

    public function facebookCommentUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $this->setBsToggle('facebook_comment', $request->all(), 1);
        foreach ($request->input('types', []) as $type) {
            if ($request->has($type)) {
                $this->overWriteEnvFile($type, $request->input($type));
            }
        }
        $this->clearCache();

        return $this->ok($this->getBs(['facebook_comment']), 'Facebook comment updated');
    }

    public function googleAnalyticsShow(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        return $this->ok([
            'toggles' => $this->getBs(['google_analytics', 'google_tag_manager', 'facebook_pixel']),
            'env' => $this->getEnv(['TRACKING_ID', 'GOOGLE_TAG_MANAGER_ID', 'FACEBOOK_PIXEL_ID']),
        ]);
    }

    public function googleAnalyticsUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        foreach (['google_analytics', 'google_tag_manager', 'facebook_pixel'] as $toggle) {
            if ($request->has($toggle)) {
                $this->setBsToggle($toggle, $request->all(), 1);
            }
        }
        foreach (['TRACKING_ID', 'GOOGLE_TAG_MANAGER_ID', 'FACEBOOK_PIXEL_ID'] as $envKey) {
            if ($request->has($envKey)) {
                $this->overWriteEnvFile($envKey, $request->input($envKey));
            }
        }
        $this->clearCache();

        return $this->ok($this->googleAnalyticsShow($request)->getData(true)['data'], 'Google analytics updated');
    }

    public function googleRecaptchaShow(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        return $this->ok([
            'toggle' => get_setting('google_recaptcha'),
            'env' => $this->getEnv(['CAPTCHA_KEY', 'RECAPTCHA_SECRET_KEY', 'RECAPTCHA_SCORE_THRESHOLD']),
        ]);
    }

    public function googleRecaptchaUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $this->setBsToggle('google_recaptcha', $request->all(), 1);
        foreach (['CAPTCHA_KEY', 'RECAPTCHA_SECRET_KEY', 'RECAPTCHA_SCORE_THRESHOLD'] as $envKey) {
            if ($request->has($envKey)) {
                $this->overWriteEnvFile($envKey, $request->input($envKey));
            }
        }
        $this->clearCache();

        return $this->ok($this->googleRecaptchaShow($request)->getData(true)['data'], 'Google reCAPTCHA updated');
    }

    public function googleMapShow(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        return $this->ok([
            'toggle' => get_setting('google_map'),
            'env' => $this->getEnv(['MAP_API_KEY']),
            'location' => $this->getBs(['google_map_latitude', 'google_map_longtitude']),
        ]);
    }

    public function googleMapUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $this->setBsToggle('google_map', $request->all(), 1);
        if ($request->has('MAP_API_KEY')) {
            $this->overWriteEnvFile('MAP_API_KEY', $request->input('MAP_API_KEY'));
        }
        foreach (['google_map_latitude', 'google_map_longtitude'] as $type) {
            if ($request->has($type)) {
                $this->setBs($type, $request->input($type));
            }
        }
        $this->clearCache();

        return $this->ok($this->googleMapShow($request)->getData(true)['data'], 'Google map updated');
    }

    public function googleFirebaseShow(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        return $this->ok($this->getBs(['google_firebase']));
    }

    public function googleFirebaseUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $this->setBsToggle('google_firebase', $request->all(), 1);
        $this->clearCache();

        return $this->ok($this->getBs(['google_firebase']), 'Google Firebase updated');
    }

    public function shippingMethodShow(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        return $this->ok($this->shippingPayload());
    }

    public function shippingMethodUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'shipping_type' => 'required|string|in:area_wise_shipping,product_wise_shipping,flat_rate,seller_wise_shipping,carrier_wise_shipping,zone_wise_shipping',
            'shipping_scope' => 'required|string|in:international,single_country',
            'shipping_country_id' => 'nullable|integer|exists:countries,id',
        ]);

        if ($data['shipping_scope'] === 'single_country' && empty($data['shipping_country_id'])) {
            return $this->fail('Please select a country for particular-country shipping.');
        }

        $this->setBs('shipping_type', $data['shipping_type']);
        $this->setBs('shipping_scope', $data['shipping_scope']);
        $this->setBs(
            'shipping_country_id',
            $data['shipping_scope'] === 'single_country' ? (string) (int) $data['shipping_country_id'] : ''
        );

        if ($data['shipping_scope'] === 'single_country') {
            Country::where('id', (int) $data['shipping_country_id'])->update(['status' => 1, 'deleted_at' => null]);
        }

        if (function_exists('refresh_business_settings_cache')) {
            refresh_business_settings_cache();
        }
        $this->clearCache();

        return $this->ok($this->shippingPayload(), 'Shipping method updated');
    }

    public function shippingConfigShow(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        return $this->ok(array_merge(
            $this->getBs(['flat_rate_shipping_cost', 'shipping_cost_admin', 'has_state']),
            $this->shippingPayload()
        ));
    }

    public function shippingConfigUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'flat_rate_shipping_cost' => 'nullable|numeric|min:0',
            'shipping_cost_admin' => 'nullable|numeric|min:0',
            'has_state' => 'nullable|boolean',
        ]);

        foreach ($data as $type => $value) {
            if ($value !== null) {
                $this->setBs($type, $value);
            }
        }
        $this->clearCache();

        return $this->ok(array_merge(
            $this->getBs(['flat_rate_shipping_cost', 'shipping_cost_admin', 'has_state']),
            $this->shippingPayload()
        ), 'Shipping configuration updated');
    }

    protected function shippingPayload(): array
    {
        $bs = $this->getBs(['shipping_type', 'shipping_scope', 'shipping_country_id']);
        $storedScope = $bs['shipping_scope'] ?? null;
        $countryId = !empty($bs['shipping_country_id']) ? (int) $bs['shipping_country_id'] : null;

        // Sensible default: one active country → particular-country mode
        if ($storedScope === null || $storedScope === '') {
            $active = Country::query()->where('status', 1)->orderBy('id')->get(['id', 'name', 'code', 'status']);
            if ($active->count() === 1) {
                $storedScope = 'single_country';
                $countryId = (int) $active->first()->id;
            } else {
                $storedScope = 'international';
            }
        }

        $scope = $storedScope === 'single_country' ? 'single_country' : 'international';
        $country = $countryId
            ? Country::query()->where('id', $countryId)->first(['id', 'name', 'code', 'status'])
            : null;

        return [
            'shipping_type' => $bs['shipping_type'] ?? 'flat_rate',
            'shipping_scope' => $scope,
            'shipping_country_id' => $country?->id,
            'shipping_country' => $country,
            'countries' => Country::query()->orderBy('name')->get(['id', 'name', 'code', 'status']),
        ];
    }
}