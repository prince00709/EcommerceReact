<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Admin\Concerns\SetupApiHelpers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WebsiteApiController extends Controller
{
    use SetupApiHelpers;

    /** @var array<int, string> */
    protected array $appearanceKeys = [
        // System
        'site_name',
        'website_name',
        'site_motto',
        'site_icon',
        'system_logo_white',
        'system_logo_black',
        'uploaded_image_format',
        // General
        'base_color',
        'base_hov_color',
        'secondary_base_color',
        'secondary_base_hov_color',
        'flash_deal_banner',
        'flash_deal_banner_small',
        // Watermark
        'use_image_watermark',
        'image_watermark_type',
        'watermark_image',
        'watermark_text',
        'watermark_text_size',
        'watermark_text_color',
        'watermark_position',
        // SEO
        'meta_title',
        'meta_description',
        'meta_keywords',
        'meta_image',
        // Scripts
        'header_script',
        'footer_script',
        // Admin page hero theme
        'admin_page_header_bg_mode',
        'admin_page_header_bg',
        'admin_page_header_bg_from',
        'admin_page_header_bg_to',
        'admin_page_header_text',
        'admin_page_header_muted',
    ];

    /** @var array<int, string> */
    protected array $assetKeys = [
        'site_icon',
        'system_logo_white',
        'system_logo_black',
        'flash_deal_banner',
        'flash_deal_banner_small',
        'watermark_image',
        'meta_image',
    ];

    public function appearanceShow(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $this->getBs($this->appearanceKeys);
        $data['timezone'] = function_exists('app_timezone') ? app_timezone() : config('app.timezone');
        $data['timezones'] = function_exists('timezones') ? timezones() : [];

        foreach ($this->assetKeys as $key) {
            $data[$key.'_url'] = !empty($data[$key]) ? uploaded_asset($data[$key]) : null;
        }

        // Defaults for page hero (match current black SPA headers)
        $data['admin_page_header_bg_mode'] = $data['admin_page_header_bg_mode'] ?: 'gradient';
        $data['admin_page_header_bg'] = $data['admin_page_header_bg'] ?: '#090909';
        $data['admin_page_header_bg_from'] = $data['admin_page_header_bg_from'] ?: '#090909';
        $data['admin_page_header_bg_to'] = $data['admin_page_header_bg_to'] ?: '#102033';
        $data['admin_page_header_text'] = $data['admin_page_header_text'] ?: '#ffffff';
        $data['admin_page_header_muted'] = $data['admin_page_header_muted'] ?: '#a3a3a3';

        return $this->ok($data);
    }

    public function appearanceUpdate(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $types = $request->input('types');
        if (!is_array($types) || !count($types)) {
            // Allow posting flat keys without types[]
            $types = array_values(array_filter(
                array_merge($this->appearanceKeys, ['timezone']),
                fn ($key) => $request->has($key)
            ));
        }

        $allowed = array_flip(array_merge($this->appearanceKeys, ['timezone']));

        foreach ($types as $type) {
            if (!isset($allowed[$type])) {
                continue;
            }

            $value = $request->input($type);

            if ($type === 'site_name') {
                $this->overWriteEnvFile('APP_NAME', (string) $value);
                $this->setBs('site_name', $value);
                continue;
            }

            if ($type === 'timezone') {
                $this->overWriteEnvFile('APP_TIMEZONE', (string) $value);
                continue;
            }

            if ($type === 'use_image_watermark') {
                $on = !empty($value) && $value !== '0' && $value !== 'off' && $value !== false;
                $this->setBs($type, $on ? 'on' : '0');
                continue;
            }

            $this->setBs($type, $value);
        }

        $this->clearCache();

        return $this->appearanceShow($request);
    }
}
