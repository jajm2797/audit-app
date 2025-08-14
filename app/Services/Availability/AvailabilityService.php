<?php

namespace App\Services\Availability;

use App\Models\OfficeSpaceTowerArea;

interface AvailabilityService
{
    public function getAvailableOfficesForArea(OfficeSpaceTowerArea $area): int;
}