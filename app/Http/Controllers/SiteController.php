<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use App\Services\ContentItemRenderer;
use Illuminate\Http\Response;

class SiteController extends Controller
{
    private function content(): SiteContent
    {
        return SiteContent::firstOrCreate([], [
            'html' => file_get_contents(resource_path('site/index.html')),
            'css' => file_get_contents(resource_path('site/style.css')),
            'javascript' => file_get_contents(resource_path('site/script.js')),
        ]);
    }

    public function show(ContentItemRenderer $renderer): Response
    {
        $html = $renderer->render($this->content()->html);
        $html = str_replace(
            ['href="style.css"', 'src="script.js"', 'public/images/', 'public/videos/'],
            ['href="'.route('site.style').'"', 'src="'.route('site.script').'"', '/site/images/', '/site/videos/'],
            $html
        );

        return response($html)->header('Content-Type', 'text/html; charset=UTF-8');
    }

    public function style(): Response
    {
        return response($this->content()->css)->header('Content-Type', 'text/css; charset=UTF-8');
    }

    public function script(): Response
    {
        return response($this->content()->javascript)->header('Content-Type', 'application/javascript; charset=UTF-8');
    }
}
