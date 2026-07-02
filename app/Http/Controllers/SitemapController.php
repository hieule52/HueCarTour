<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Tour;
use App\Models\PopularRoute;
use App\Models\BlogPost;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $locales = ['en', 'ko', 'ja', 'zh-cn', 'zh-tw'];
        $urls = [];

        // Main static paths
        $staticPaths = [
            '/',
            '/xe',
            '/tour',
            '/spa',
            '/thu-vien',
            '/tin-tuc',
            '/lien-he'
        ];

        // 1. Static Pages (Default Locale - Vietnamese)
        foreach ($staticPaths as $path) {
            $urls[] = url($path);
        }

        // Static Pages (Other Locales)
        foreach ($locales as $locale) {
            foreach ($staticPaths as $path) {
                // If it's the root path of the locale, e.g., /en, handle trailing slash carefully
                $localePath = $path === '/' ? $locale : $locale . $path;
                $urls[] = url($localePath);
            }
        }

        // 2. Active Vehicles
        $vehicles = Vehicle::active()->get();
        foreach ($vehicles as $vehicle) {
            $urls[] = route('vehicles.show', ['vehicle' => $vehicle->slug]);
            foreach ($locales as $locale) {
                $urls[] = route("{$locale}.vehicles.show", ['vehicle' => $vehicle->slug]);
            }
        }

        // 3. Active Tours
        $tours = Tour::active()->get();
        foreach ($tours as $tour) {
            $urls[] = route('tours.show', ['tour' => $tour->slug]);
            foreach ($locales as $locale) {
                $urls[] = route("{$locale}.tours.show", ['tour' => $tour->slug]);
            }
        }

        // 4. Active Popular Routes
        $routes = PopularRoute::active()->get();
        foreach ($routes as $route) {
            $urls[] = route('routes.show', ['route' => $route->slug]);
            foreach ($locales as $locale) {
                $urls[] = route("{$locale}.routes.show", ['route' => $route->slug]);
            }
        }

        // 5. Published Blog Posts
        $posts = BlogPost::published()->get();
        foreach ($posts as $post) {
            $urls[] = route('blog.show', ['post' => $post->slug]);
            foreach ($locales as $locale) {
                $urls[] = route("{$locale}.blog.show", ['post' => $post->slug]);
            }
        }

        // Generate XML content
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            $xml .= "    <url>\n";
            $xml .= "        <loc>" . htmlspecialchars($url) . "</loc>\n";
            $xml .= "        <changefreq>daily</changefreq>\n";
            $xml .= "        <priority>0.8</priority>\n";
            $xml .= "    </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml',
        ]);
    }
}
