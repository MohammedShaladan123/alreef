<?php

namespace App\Services;

use App\Models\ContentItem;
use DOMDocument;
use DOMElement;
use DOMXPath;

class ContentItemRenderer
{
    private const CLASSES = ['services'=>'services-grid','equipment'=>'equipment-grid','features'=>'why-grid','certifications'=>'cert-grid','partners'=>'partners-list','gallery'=>'gallery-grid'];

    public function render(string $html): string
    {
        $doc=new DOMDocument('1.0','UTF-8'); libxml_use_internal_errors(true); $doc->loadHTML('<?xml encoding="UTF-8">'.$html); libxml_clear_errors(); $xp=new DOMXPath($doc);
        foreach (self::CLASSES as $section=>$class) {
            $items=ContentItem::where('section',$section)->where('is_active',true)->orderBy('sort_order')->orderBy('id')->get();
            if ($items->isEmpty()) continue;
            $container=$xp->query("//*[contains(concat(' ',normalize-space(@class),' '),' $class ')]")->item(0); if (!$container instanceof DOMElement) continue;
            while ($container->firstChild) $container->removeChild($container->firstChild);
            foreach ($items as $i=>$item) $this->append($doc,$container,$this->template($section,$item,$i));
        }
        foreach ($doc->childNodes as $child) if ($child->nodeType===XML_PI_NODE) { $doc->removeChild($child); break; }
        $doc->encoding='UTF-8'; return $doc->saveHTML();
    }

    private function template(string $section, ContentItem $i, int $index): string
    {
        $t=htmlspecialchars($i->title,ENT_QUOTES,'UTF-8'); $d=htmlspecialchars($i->description??'',ENT_QUOTES,'UTF-8'); $ic=htmlspecialchars($i->icon??'',ENT_QUOTES,'UTF-8'); $im=htmlspecialchars($i->image??'',ENT_QUOTES,'UTF-8');
        return match($section) {
            'services'=>"<article class='service-card reveal'><span>$ic</span><h3>$t</h3><p>$d</p></article>",
            'equipment'=>"<article class='equipment-card reveal'><img src='$im' alt='$t'><span>$ic</span><h3>$t</h3><p>$d</p></article>",
            'features'=>"<article class='dark-card reveal'><span>$ic</span><h3>$t</h3><p>$d</p></article>",
            'certifications'=>"<article class='cert-card reveal'><span>$ic</span><div><h3>$t</h3><p>$d</p></div></article>",
            'partners'=>"<span>$t</span>",
            'gallery'=>"<figure class='".($index===0?'big ':'')."reveal'><img src='$im' alt='$t'><figcaption>$t</figcaption></figure>",
        };
    }

    private function append(DOMDocument $doc, DOMElement $container, string $html): void
    {
        $tmp=new DOMDocument('1.0','UTF-8'); libxml_use_internal_errors(true); $tmp->loadHTML('<?xml encoding="UTF-8"><body>'.$html.'</body>'); libxml_clear_errors();
        foreach ($tmp->getElementsByTagName('body')->item(0)->childNodes as $node) $container->appendChild($doc->importNode($node,true));
    }
}
