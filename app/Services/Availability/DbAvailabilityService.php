<?php

namespace App\Services\Availability;

use App\Models\OfficeSpaceTowerArea;

class DbAvailabilityService implements AvailabilityService
{
    public function getAvailableOfficesForArea(OfficeSpaceTowerArea $area): int
    {
        if (!is_null($area->availability_override)) {
            return (int) $area->availability_override;
        }

        // Fallback: integrate with CRM or compute from another table in the future.
        return 0;
    }
}