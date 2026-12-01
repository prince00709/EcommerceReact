<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\Admin\Concerns\SetupApiHelpers;
use App\Http\Controllers\Controller;
use App\Models\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Image;

class MediaApiController extends Controller
{
    use SetupApiHelpers;

    public function upload(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $request->validate([
            'file' => 'required|file|max:51200',
        ]);

        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());
        $imageExt = ['jpg', 'jpeg', 'png', 'svg', 'webp', 'gif'];
        $videoExt = ['mp4', 'webm', 'ogg', 'mov', 'm4v'];
        $allowed = array_merge($imageExt, $videoExt);
        if (!in_array($extension, $allowed, true)) {
            return $this->fail('Only image or video files are allowed (jpg, png, webp, gif, svg, mp4, webm, mov).');
        }

        $isVideo = in_array($extension, $videoExt, true);

        $upload = new Upload();
        $original = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $upload->file_original_name = $original;

        if ($isVideo) {
            $path = 'uploads/all/'.Str::random(40).'.'.$extension;
            $file->move(base_path('public/uploads/all'), basename($path));
            $size = @filesize(base_path('public/').$path) ?: 0;
        } elseif ($extension === 'svg') {
            $path = 'uploads/all/'.Str::random(40).'.svg';
            $file->move(base_path('public/uploads/all'), basename($path));
            $size = @filesize(base_path('public/').$path) ?: 0;
        } else {
            try {
                if (get_setting('uploaded_image_format') && get_setting('uploaded_image_format') !== 'default') {
                    $extension = get_setting('uploaded_image_format');
                }
                $path = 'uploads/all/'.Str::random(40).'.'.$extension;
                $img = Image::make($file->getRealPath())->encode($extension, 85);
                $img->save(base_path('public/').$path);
                clearstatcache();
                $size = $img->filesize() ?: (@filesize(base_path('public/').$path) ?: 0);
            } catch (\Throwable $e) {
                $path = 'uploads/all/'.Str::random(40).'.'.$extension;
                $file->move(base_path('public/uploads/all'), basename($path));
                $size = @filesize(base_path('public/').$path) ?: 0;
            }
        }

        $upload->extension = $extension;
        $upload->file_name = $path;
        $upload->user_id = Auth::id();
        $upload->type = $isVideo ? 'video' : 'image';
        $upload->file_size = $size;
        $upload->save();

        return $this->ok([
            'id' => $upload->id,
            'url' => uploaded_asset($upload->id),
            'name' => $upload->file_original_name,
        ], 'Uploaded', 201);
    }

    public function resolve(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $ids = collect(explode(',', (string) $request->query('ids', '')))
            ->map(fn ($id) => (int) trim($id))
            ->filter()
            ->unique()
            ->values();

        $items = [];
        foreach ($ids as $id) {
            $items[] = [
                'id' => $id,
                'url' => uploaded_asset($id),
            ];
        }

        return $this->ok($items);
    }
}
