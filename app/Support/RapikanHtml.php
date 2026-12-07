<?php

namespace App\Support;

use DOMDocument;

/**
 * Merapikan HTML isi dari editor CMS sebelum ditampilkan: tag yang tidak ditutup ditutup dan tag penutup yang
 * berlebih dibuang. Tanpa ini, isi lama yang tagnya tidak seimbang (mis. <table> tanpa </table>) "menelan" sisa
 * halaman, termasuk skrip Livewire, sehingga Livewire memberi peringatan "missing closing tags" dan tata letak rusak.
 */
class RapikanHtml
{
    public static function rapikan(?string $html): string
    {
        $html = (string) $html;
        if (trim($html) === '') {
            return '';
        }

        // Tag <html>/<head>/<body> yang terbawa dari tempelan dibuang dulu: </body> di tengah isi akan membuat
        // parser menganggap isi sudah selesai dan sisanya hilang.
        $html = preg_replace('#</?(?:html|head|body)\b[^>]*>#i', '', $html);

        $dom = new DOMDocument();
        $lama = libxml_use_internal_errors(true);
        // Dibungkus <body>, bukan <div>: tag penutup </div> yang berlebih di isi lalu diabaikan, bukan menutup
        // pembungkusnya (yang membuat sisa isi sesudahnya hilang).
        $ok = $dom->loadHTML(
            '<?xml encoding="UTF-8"><html><body>' . $html . '</body></html>',
            LIBXML_HTML_NODEFDTD | LIBXML_NONET | LIBXML_PARSEHUGE
        );
        libxml_clear_errors();
        libxml_use_internal_errors($lama);

        $akar = $ok ? $dom->getElementsByTagName('body')->item(0) : null;
        if (!$akar) {
            return $html;
        }

        $hasil = '';
        foreach ($akar->childNodes as $node) {
            $hasil .= $dom->saveHTML($node);
        }

        return $hasil;
    }
}
