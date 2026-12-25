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
}
