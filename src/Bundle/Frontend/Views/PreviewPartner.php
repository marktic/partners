<?php

declare(strict_types=1);

namespace Marktic\Partners\Bundle\Frontend\Views;

use Marktic\Partners\Partners\Models\Partner;

/** Values used by the frontend logo templates for a single site placement. */
final readonly class PreviewPartner
{
    public string $name;
    public string $label;
    public ?string $url;
    private ?string $logo;

    public function __construct(Partner $partner, ?string $label)
    {
        $this->name = $partner->name;
        $this->label = $label ?: ($partner->label ?: $partner->name);
        $this->url = $partner->url ?: ($partner->metadata['website'] ?? null);
        $this->logo = $partner->getLogoUrl();
    }

    public function getLogoUrl(): ?string
    {
        return $this->logo;
    }
}
