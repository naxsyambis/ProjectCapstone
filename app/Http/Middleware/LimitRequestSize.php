<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LimitRequestSize
{
    /**
     * Batas maksimal payload JSON/query standar: 10 KB (10.240 bytes)
     */
    public const MAX_API_BYTES = 10240;

    /**
     * Batas khusus endpoint upload file gambar: 2 MB (2.097.152 bytes)
     */
    public const MAX_UPLOAD_BYTES = 2097152;

    public function handle(Request $request, Closure $next): Response
    {
        $maxBytes = $request->is('api/profil/foto')
            ? self::MAX_UPLOAD_BYTES
            : self::MAX_API_BYTES;

        // Cek header Content-Length maupun ukuran raw body & query string
        $contentLength = (int) $request->header('Content-Length', 0);
        $rawBodySize   = strlen($request->getContent());
        $querySize     = strlen($request->getQueryString() ?? '');

        $totalSize = max($contentLength, $rawBodySize) + $querySize;

        if ($totalSize > $maxBytes) {
            return response()->json([
                'message' => 'Ukuran request/payload melebihi batas aman maksimal yang diizinkan.',
            ], 413); // 413 Content Too Large
        }

        return $next($request);
    }
}