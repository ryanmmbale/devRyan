<?php

namespace App\Actions;

use Illuminate\Support\Facades\Storage;

/**
 * URL for a file on the public disk.
 *
 * A local disk builds its URL from APP_URL, which is wrong the moment the app
 * is served anywhere else — artisan serve on :8000, a tunnel, a staging
 * domain. The path alone resolves against whatever host the page was actually
 * loaded from. Remote disks keep their full URL, since there the host is the
 * whole point.
 */
class PublicFileUrl
{
    public function __invoke(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        $url = Storage::disk('public')->url($path);

        return config('filesystems.disks.public.driver') === 'local'
            ? (parse_url($url, PHP_URL_PATH) ?: $url)
            : $url;
    }
}
