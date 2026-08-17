<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

class PageContentEditor
{
    public function sections(string $html): array
    {
        [$document, $xpath] = $this->document($html);
        $sections = [];

        foreach ($xpath->query('//body//*[self::header or self::section or self::footer]') as $section) {
            if (!$section instanceof DOMElement || $this->hasSectionAncestor($section)) continue;
            $fields = [];
            foreach ($xpath->query('.//*[not(self::script or self::style or self::textarea)]/text()[normalize-space()]', $section) as $node) {
                if ($this->isInside($node, ['script', 'style', 'svg'])) continue;
                $fields[] = ['key' => md5($node->getNodePath()), 'path' => $node->getNodePath(), 'type' => 'text', 'label' => $this->fieldLabel($node), 'value' => trim($node->nodeValue)];
            }
            foreach ($xpath->query('.//img[@src]', $section) as $image) {
                $fields[] = $this->attributeField($image, 'src', 'رابط الصورة', 'image');
                if ($image->hasAttribute('alt')) $fields[] = $this->attributeField($image, 'alt', 'وصف الصورة', 'text');
            }
            foreach ($xpath->query('.//a[@href]', $section) as $link) {
                if (!str_starts_with($link->getAttribute('href'), '#')) $fields[] = $this->attributeField($link, 'href', 'الرابط', 'url');
            }
            if ($fields) $sections[] = ['title' => $this->sectionTitle($section, $xpath), 'key' => md5($section->getNodePath()), 'fields' => $fields];
        }
        return $sections;
    }

    public function update(string $html, array $values): string
    {
        [$document, $xpath] = $this->document($html);
        $allowed = [];
        foreach ($this->sections($html) as $section) foreach ($section['fields'] as $field) $allowed[$field['key']] = $field;

        foreach ($values as $key => $value) {
            if (!isset($allowed[$key]) || !is_string($value)) continue;
            $field = $allowed[$key];
            $node = $xpath->query($field['path'])->item(0);
            if (!$node) continue;
            if (isset($field['attribute']) && $node instanceof DOMElement) {
                $node->setAttribute($field['attribute'], trim($value));
            } else {
                $original = $node->nodeValue;
                $node->nodeValue = (preg_match('/^\s/u', $original) ? ' ' : '').trim($value).(preg_match('/\s$/u', $original) ? ' ' : '');
            }
        }
        return $document->saveHTML();
    }

    private function document(string $html): array
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        foreach ($document->childNodes as $child) if ($child->nodeType === XML_PI_NODE) { $document->removeChild($child); break; }
        $document->encoding = 'UTF-8';
        return [$document, new DOMXPath($document)];
    }

    private function hasSectionAncestor(DOMElement $element): bool
    {
        for ($parent = $element->parentNode; $parent; $parent = $parent->parentNode) if ($parent instanceof DOMElement && in_array($parent->tagName, ['header', 'section', 'footer'], true)) return true;
        return false;
    }

    private function isInside(DOMNode $node, array $tags): bool
    {
        for ($parent = $node->parentNode; $parent; $parent = $parent->parentNode) if ($parent instanceof DOMElement && in_array($parent->tagName, $tags, true)) return true;
        return false;
    }

    private function sectionTitle(DOMElement $section, DOMXPath $xpath): string
    {
        $heading = $xpath->query('.//*[self::h1 or self::h2][1]', $section)->item(0);
        if ($heading && trim($heading->textContent)) return trim($heading->textContent);
        return ['header' => 'رأس الصفحة والقائمة', 'footer' => 'تذييل الصفحة'][$section->tagName] ?? ($section->getAttribute('id') ?: 'قسم الصفحة');
    }

    private function fieldLabel(DOMNode $node): string
    {
        $tag = $node->parentNode instanceof DOMElement ? $node->parentNode->tagName : '';
        return match ($tag) { 'h1' => 'العنوان الرئيسي', 'h2', 'h3', 'h4' => 'عنوان', 'p' => 'وصف', 'a' => 'نص الرابط أو الزر', 'span', 'strong' => 'نص قصير', 'label' => 'عنوان الحقل', default => 'نص' };
    }

    private function attributeField(DOMElement $element, string $attribute, string $label, string $type): array
    {
        return ['key' => md5($element->getNodePath().'@'.$attribute), 'path' => $element->getNodePath(), 'type' => $type, 'label' => $label, 'value' => $element->getAttribute($attribute), 'attribute' => $attribute];
    }
}
