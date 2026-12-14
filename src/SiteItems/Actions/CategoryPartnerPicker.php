<?php

declare(strict_types=1);

namespace Marktic\Partners\SiteItems\Actions;

use Marktic\Partners\Categories\Models\Category;
use Marktic\Partners\SiteItems\Actions\Find\GetSiteItemsForCategory;
use Marktic\Partners\Sites\Models\Site;
use Marktic\Partners\Utility\PartnersModels;
use Nip\Records\RecordManager;

final class CategoryPartnerPicker
{
    private array $available = [];
    private int $nextPosition = 0;

    public function __construct(private Category $category, iterable $partners, iterable $existing)
    {
        foreach ($partners as $partner) {
            $this->available[$partner->id] = $partner;
        }
        foreach ($existing as $item) {
            unset($this->available[$item->id_partner]);
            $this->nextPosition = max($this->nextPosition, (int) $item->pos + 1);
        }
    }

    public static function forSite(Site $site, Category $category): self
    {
        if (!$category->id_site || (int) $category->id_site !== (int) $site->id) {
            throw new \InvalidArgumentException('Category does not belong to this site.');
        }
        $partners = PartnersModels::partners()->findByParams([
            'where' => [
                $site->tenant === null ? ['tenant IS NULL'] : ['tenant = ?', $site->tenant],
                $site->tenant_id === null ? ['tenant_id IS NULL'] : ['tenant_id = ?', $site->tenant_id],
            ],
            'order' => ['name', 'id'],
        ]);

        return new self($category, $partners, GetSiteItemsForCategory::for($category)->fetch());
    }

    public function options(): array
    {
        $options = [];
        foreach ($this->available as $partner) {
            $options[] = [
                'id' => $partner->id,
                'name' => $partner->name,
                'label' => $partner->label,
                'logo' => $partner->getLogoUrl(),
            ];
        }

        return $options;
    }

    public function add(array $ids, RecordManager $items): bool
    {
        $selected = [];
        foreach ($ids as $id) {
            if ((!is_string($id) && !is_int($id)) || !isset($this->available[$id])) {
                return false;
            }
            $selected[$id] = true;
        }
        if (!$selected) {
            return false;
        }

        $db = $items->getDB();
        $db->execute('START TRANSACTION');
        try {
            $position = $this->nextPosition;
            foreach (array_keys($selected) as $id) {
                $item = $items->getNew();
                $item->id_site = $this->category->id_site;
                $item->id_category = $this->category->id;
                $item->id_partner = $id;
                $item->label = '';
                $item->pos = $position++;
                if (!$items->insert($item)) {
                    throw new \RuntimeException('Failed to add partner to category.');
                }
            }
            $db->execute('COMMIT');
        } catch (\Throwable $exception) {
            $db->execute('ROLLBACK');
            throw $exception;
        }

        return true;
    }
}
