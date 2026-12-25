<?php
declare(strict_types=1);

namespace Themes\Rozier\TwigExtension;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

final class RozierExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('css_color', [self::class, 'getCssColor']),
            new TwigFilter('safeInlineMarkdown', [self::class, 'safeInlineMarkdown'], ['is_safe' => ['html']]),
        ];
    }

    /**
     * Colors are printed in stylesheets: only accept the characters used by
     * hexadecimal colors, named colors and CSS color functions.
     *
     * @param mixed $color
     * @return string|null
     */
    public static function getCssColor($color): ?string
    {
        return is_string($color) && 1 === preg_match('/^[a-zA-Z0-9#(),.%\s-]+$/', $color) ? $color : null;
    }

    /**
     * Labels and descriptions may use Markdown, but never HTML nor script links.
     * Text is escaped beforehand: Parsedown safe mode is missing before 1.7.
     *
     * @param mixed $text
     * @return string
     */
    public static function safeInlineMarkdown($text): string
    {
        $html = (new \Parsedown())->line(htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8'));
        // Parsedown escapes link URLs and code again.
        $html = preg_replace('/&amp;(amp|lt|gt|quot|#039);/', '&$1;', $html);

        // Read every attribute as a whole, so that a value is never taken for an attribute.
        return preg_replace_callback('/ ([a-z]+)="([^"]*)"/i', function (array $matches): string {
            if (in_array(strtolower($matches[1]), ['href', 'src'], true) &&
                1 !== preg_match('~^(https?:|mailto:|/|#)~i', $matches[2])) {
                return ' ' . $matches[1] . '="#"';
            }
            return $matches[0];
        }, $html);
    }
}
