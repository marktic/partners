<?php

declare(strict_types=1);

namespace Marktic\Partners\Partners\Actions;

use Marktic\Partners\Partners\Models\Partners;
use Marktic\Partners\Utility\PartnersModels;
use Nip\Records\Collections\Collection;
use Nip\Records\Record;

/**
 * Class ListPartners
 *
 * @package Marktic\Partners\Partners\Actions
 */
class ListPartners
{
    /**
     * @param Record|null $tenant Filter by tenant
     * @return Collection
     */
    public function handle(?Record $tenant = null): Collection
    {
        /** @var Partners $partners */
        $partners = PartnersModels::partners();
        $query = $partners->newQuery();

        if ($tenant !== null) {
            $query->where('tenant = ?', $tenant->getManager()->getMorphName());
            $query->where('tenant_id = ?', $tenant->id);
        }

        return $query->get();
    }
}
