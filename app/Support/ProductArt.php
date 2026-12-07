<?php

namespace App\Support;

/**
 * Flat SVG illustrations used as product imagery when no photo is uploaded.
 * This keeps the demo free of unlicensed stock photos while still looking
 * like a coherent catalogue. Each product picks a shape and a tone.
 */
final class ProductArt
{
    /** tone => [background, body, accent] */
    public const TONES = [
        'sand' => ['#EFE6D8', '#D9C3A0', '#A98458'],
        'clay' => ['#F1E3DA', '#C9785A', '#8F4A33'],
        'sage' => ['#E6EBE1', '#A3B293', '#66775A'],
        'ink' => ['#E7E6E3', '#3A3A38', '#1E1E1D'],
        'stone' => ['#ECEAE6', '#B9B4AC', '#7D7870'],
        'oat' => ['#F4EFE6', '#E4D7BF', '#B5A283'],
        'moss' => ['#E3E6DC', '#6F7A55', '#454D33'],
        'rust' => ['#F2E1D6', '#B5562F', '#7A3519'],
    ];

    public const SHAPES = ['vase', 'bowl', 'lamp', 'chair', 'table', 'stool', 'pillow', 'mug', 'candle', 'plate', 'shelf', 'throw', 'sofa'];

    public static function svg(string $shape, string $tone, string $label = ''): string
    {
        [$bg, $body, $accent] = self::TONES[$tone] ?? self::TONES['sand'];
        $shape = in_array($shape, self::SHAPES, true) ? $shape : 'vase';
        $label = e($label);

        $art = match ($shape) {
            'vase' => <<<SVG
                <path d="M182 118h36v22c0 10 10 18 22 34 26 34 48 70 48 128 0 70-38 118-88 118s-88-48-88-118c0-58 22-94 48-128 12-16 22-24 22-34z" fill="{$body}"/>
                <rect x="176" y="108" width="48" height="14" rx="4" fill="{$accent}"/>
                <path d="M128 300c24 10 120 10 144 0" stroke="{$accent}" stroke-width="3" fill="none" opacity=".5"/>
                SVG,
            'bowl' => <<<SVG
                <path d="M84 270h232c0 76-52 130-116 130S84 346 84 270z" fill="{$body}"/>
                <ellipse cx="200" cy="270" rx="116" ry="22" fill="{$accent}"/>
                <ellipse cx="200" cy="268" rx="100" ry="15" fill="{$bg}" opacity=".55"/>
                SVG,
            'lamp' => <<<SVG
                <path d="M138 110h124l34 110H104z" fill="{$body}"/>
                <rect x="194" y="220" width="12" height="160" fill="{$accent}"/>
                <ellipse cx="200" cy="392" rx="62" ry="14" fill="{$accent}"/>
                <ellipse cx="200" cy="222" rx="96" ry="8" fill="{$accent}" opacity=".35"/>
                SVG,
            'chair' => <<<SVG
                <rect x="132" y="110" width="136" height="150" rx="10" fill="{$body}"/>
                <rect x="118" y="252" width="164" height="34" rx="8" fill="{$accent}"/>
                <rect x="130" y="286" width="12" height="118" fill="{$accent}"/>
                <rect x="258" y="286" width="12" height="118" fill="{$accent}"/>
                SVG,
            'table' => <<<SVG
                <rect x="70" y="214" width="260" height="22" rx="4" fill="{$body}"/>
                <rect x="96" y="236" width="16" height="168" fill="{$accent}"/>
                <rect x="288" y="236" width="16" height="168" fill="{$accent}"/>
                <rect x="70" y="236" width="260" height="6" fill="{$accent}" opacity=".35"/>
                SVG,
            'stool' => <<<SVG
                <ellipse cx="200" cy="236" rx="92" ry="24" fill="{$body}"/>
                <rect x="108" y="236" width="184" height="16" fill="{$body}"/>
                <ellipse cx="200" cy="252" rx="92" ry="20" fill="{$accent}" opacity=".5"/>
                <path d="M132 258l-20 146M268 258l20 146M200 270v136" stroke="{$accent}" stroke-width="12" stroke-linecap="round"/>
                SVG,
            'pillow' => <<<SVG
                <path d="M96 176c38 10 170 10 208 0 14 40 14 152 0 192-38-10-170-10-208 0-14-40-14-152 0-192z" fill="{$body}"/>
                <path d="M118 272h164" stroke="{$accent}" stroke-width="3" stroke-dasharray="2 8" stroke-linecap="round"/>
                SVG,
            'mug' => <<<SVG
                <rect x="124" y="190" width="132" height="190" rx="14" fill="{$body}"/>
                <path d="M256 236h22a34 34 0 0 1 0 68h-22" stroke="{$accent}" stroke-width="16" fill="none"/>
                <rect x="124" y="190" width="132" height="22" rx="10" fill="{$accent}" opacity=".45"/>
                SVG,
            'candle' => <<<SVG
                <rect x="146" y="210" width="108" height="180" rx="8" fill="{$body}"/>
                <ellipse cx="200" cy="210" rx="54" ry="12" fill="{$accent}" opacity=".5"/>
                <path d="M200 150c14 18 14 38 0 46-14-8-14-28 0-46z" fill="{$accent}"/>
                <rect x="198" y="192" width="4" height="18" fill="#1E1E1D"/>
                SVG,
            'plate' => <<<SVG
                <ellipse cx="200" cy="276" rx="138" ry="56" fill="{$accent}"/>
                <ellipse cx="200" cy="268" rx="138" ry="56" fill="{$body}"/>
                <ellipse cx="200" cy="268" rx="86" ry="32" fill="{$bg}" opacity=".5"/>
                SVG,
            'shelf' => <<<SVG
                <rect x="96" y="96" width="208" height="310" fill="none" stroke="{$accent}" stroke-width="12"/>
                <rect x="96" y="196" width="208" height="10" fill="{$accent}"/>
                <rect x="96" y="296" width="208" height="10" fill="{$accent}"/>
                <rect x="124" y="140" width="30" height="56" fill="{$body}"/><rect x="160" y="152" width="22" height="44" fill="{$body}" opacity=".7"/>
                <circle cx="250" cy="268" r="28" fill="{$body}"/>
                SVG,
            'throw' => <<<SVG
                <rect x="90" y="300" width="220" height="40" rx="6" fill="{$accent}"/>
                <rect x="100" y="262" width="200" height="40" rx="6" fill="{$body}"/>
                <rect x="110" y="224" width="180" height="40" rx="6" fill="{$accent}" opacity=".7"/>
                <path d="M98 340v18M118 340v18M138 340v18M158 340v18M178 340v18M198 340v18M218 340v18M238 340v18M258 340v18M278 340v18M298 340v18" stroke="{$accent}" stroke-width="3"/>
                SVG,
            'sofa' => <<<SVG
                <rect x="70" y="190" width="260" height="110" rx="18" fill="{$body}"/>
                <rect x="50" y="240" width="54" height="120" rx="16" fill="{$accent}"/>
                <rect x="296" y="240" width="54" height="120" rx="16" fill="{$accent}"/>
                <rect x="100" y="282" width="200" height="66" rx="10" fill="{$body}"/>
                <path d="M200 286v60" stroke="{$accent}" stroke-width="3" opacity=".5"/>
                <rect x="84" y="360" width="10" height="30" fill="{$accent}"/><rect x="306" y="360" width="10" height="30" fill="{$accent}"/>
                SVG,
        };

        return <<<SVG
            <svg viewBox="0 0 400 500" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Illustration of {$label}" preserveAspectRatio="xMidYMid slice" class="h-full w-full">
                <rect width="400" height="500" fill="{$bg}"/>
                <ellipse cx="200" cy="420" rx="150" ry="16" fill="{$accent}" opacity=".12"/>
                {$art}
            </svg>
            SVG;
    }
}
