<?php

namespace App\Services;

use App\Models\ContentItem;
use DOMDocument;
use DOMElement;
use DOMXPath;

class ContentItemImporter
{
    private const MAP = [
        'services' => ['services-grid', 'article'], 'equipment' => ['equipment-grid', 'article'],
        'features' => ['why-grid', 'article'], 'certifications' => ['cert-grid', 'article'],
        'partners' => ['partners-list', 'span'], 'gallery' => ['gallery-grid', 'figure'],
    ];

    public function import(string $html): int
    {
        $doc = new DOMDocument('1.0', 'UTF-8'); libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8">'.$html); libxml_clear_errors(); $xp = new DOMXPath($doc); $count = 0;
        foreach (self::MAP as $section => [$class, $tag]) {
            if (ContentItem::where('section', $section)->exists()) continue;
            $nodes = $xp->query("//*[contains(concat(' ',normalize-space(@class),' '),' $class ')]/$tag");
            foreach ($nodes as $i => $node) {
                if (!$node instanceof DOMElement) continue;
                $title = $this->text($xp, './/h3|.//figcaption', $node) ?: trim($node->textContent);
                ContentItem::create(['section'=>$section,'title'=>$title,'description'=>$this->text($xp,'.//p',$node),'icon'=>$this->text($xp,'.//span',$node),'image'=>$this->attr($xp,'.//img',$node,'src'),'url'=>$this->attr($xp,'.//a',$node,'href'),'sort_order'=>$i+1,'is_active'=>true]); $count++;
            }
        }
        return $count;
    }

    private function text(DOMXPath $xp, string $query, DOMElement $node): ?string { $found=$xp->query($query,$node)->item(0); return $found ? trim($found->textContent) : null; }
    private function attr(DOMXPath $xp, string $query, DOMElement $node, string $attr): ?string { $found=$xp->query($query,$node)->item(0); return $found instanceof DOMElement ? $found->getAttribute($attr) : null; }
}
