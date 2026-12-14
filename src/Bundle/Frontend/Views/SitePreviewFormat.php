<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Frontend\Views;

enum SitePreviewFormat: string
{
    case Grid = 'grid';
    case Inline = 'inline';
    case ListView = 'list';
    case Carousel = 'carousel';

    public function template(): string
    {
        $name = $this === self::Grid ? 'index' : 'logo-' . $this->value;

        return 'MarkticPartners::/mkt_partners-partners/' . $name;
    }

    public function requiresLogo(): bool
    {
        return $this === self::Inline || $this === self::Carousel;
    }
}
