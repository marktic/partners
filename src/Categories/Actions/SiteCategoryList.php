<?php

declare(strict_types=1);

namespace Marktic\Partners\Categories\Actions;

use Marktic\Partners\Categories\Actions\Find\GetCategoriesForSite;
use Marktic\Partners\Sites\Models\Site;
use Marktic\Partners\Utility\PartnersModels;
use Nip\Database\Connections\Connection;

final class SiteCategoryList
{
    public array $categories = [];
    public array $items = [];
    public array $byCategory = [];

    public function __construct(iterable $categories, iterable $items)
    {
        foreach ($categories as $category) {
            $this->categories[$category->id] = $category;
            $this->byCategory[$category->id] = [];
        }
        foreach ($items as $item) {
            if (isset($this->categories[$item->id_category])) {
                $this->items[$item->id] = $item;
                $this->byCategory[$item->id_category][] = $item;
            }
        }
    }

    public static function forSite(Site $site): self
    {
        return new self(GetCategoriesForSite::for($site)->fetch(), PartnersModels::siteItems()->findByParams([
            'where' => [['id_site = ?', $site->id]],
            'order' => ['pos', 'id'],
        ]));
    }

    public function partners(): array
    {
        $partners = [];
        $ids = array_map(static fn ($item) => $item->id_partner, $this->items);
        foreach (PartnersModels::partners()->findByPrimary($ids) as $partner) {
            $partners[$partner->id] = $partner;
        }

        return $partners;
    }

    // Only accept a complete permutation of this site's categories and items.
    public function saveOrder(array $order, Connection $db): bool
    {
        $categories = $this->categories;
        $items = $this->items;
        foreach ($order as $group) {
            $id = $group['id'] ?? null;
            if (!is_int($id) || !isset($categories[$id]) || !is_array($group['items'] ?? null)) {
                return false;
            }
            unset($categories[$id]);
            foreach ($group['items'] as $itemId) {
                if (!is_int($itemId) || !isset($items[$itemId])) {
                    return false;
                }
                unset($items[$itemId]);
            }
        }
        if ($categories || $items) {
            return false;
        }

        $db->execute('START TRANSACTION');
        try {
            foreach (array_values($order) as $position => $group) {
                $id = $group['id'];
                $this->move($this->categories[$id], $position);
                foreach (array_values($group['items']) as $index => $itemId) {
                    $this->move($this->items[$itemId], $index, $id);
                }
            }
            $db->execute('COMMIT');
        } catch (\Throwable $exception) {
            $db->execute('ROLLBACK');
            throw $exception;
        }

        return true;
    }

    private function move($record, int $position, ?int $category = null): void
    {
        $changedCategory = $category !== null && (int) $record->id_category !== $category;
        if (!$changedCategory && (int) $record->pos === $position) {
            return;
        }
        if ($changedCategory) {
            $record->id_category = $category;
        }
        $record->pos = $position;
        if ($record->update() === false) {
            throw new \RuntimeException('Failed to save partner order.');
        }
    }
}
