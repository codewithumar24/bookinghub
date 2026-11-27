<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AvatarController extends Controller
{
    /** Deterministic SVG initials avatar — keeps us off third-party avatar services. */
    public function initials(Request $request): Response
    {
        $name = trim((string) $request->query('name', 'BH'));
        $parts = preg_split('/\s+/', $name) ?: ['B', 'H'];
        $initials = strtoupper(
            substr($parts[0] ?? 'B', 0, 1).substr($parts[count($parts) - 1] ?? 'H', 0, 1)
        );

        $palette = ['#4f46e5', '#0ea5e9', '#f97316', '#059669', '#db2777', '#7c3aed', '#0891b2'];
        $bg = $palette[array_sum(array_map('ord', str_split($name ?: 'BH'))) % count($palette)];

        $svg = <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" width="128" height="128" viewBox="0 0 128 128">
          <rect width="128" height="128" rx="24" fill="{$bg}"/>
          <text x="50%" y="50%" dy=".1em" fill="#fff" font-family="Inter,system-ui,sans-serif"
                font-size="52" font-weight="700" text-anchor="middle" dominant-baseline="middle">{$initials}</text>
        </svg>
        SVG;

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }
}
