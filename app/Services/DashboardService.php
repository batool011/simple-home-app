<?php

namespace App\Services;

use App\Contracts\DashboardServiceInterface;
use App\Models\Complaint;
use App\Models\Property;
use App\Models\User;
use Illuminate\Support\Carbon;

class DashboardService implements DashboardServiceInterface
{
    public function getDashboardData(): array
    {
        $propertiesCount = Property::count();
        $availablePropertiesCount = Property::where('status', 'available')->count();
        $soldPropertiesCount = Property::where('status', 'sold')->count();

        $complaintsCount = Complaint::count();
        $resolvedComplaintsCount = Complaint::where('status', 'resolved')->count();
        $pendingComplaintsCount = Complaint::where('status', '!=', 'resolved')->count();

        $months = collect(range(11, 0))->map(function ($offset) {
            return Carbon::now()->subMonths($offset)->startOfMonth();
        });

        $monthLabels = $months->map(function (Carbon $date) {
            return $date->format('M Y');
        })->values();

        $usersMonthlyCounts = $months->map(function (Carbon $date) {
            return User::query()
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        })->values();

        $propertiesMonthlyCounts = $months->map(function (Carbon $date) {
            return Property::query()
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
        })->values();

        $monthStats = $months->map(function (Carbon $date) {
            return [
                'label' => $date->format('M Y'),
                'complaints' => Complaint::query()
                    ->whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
                'properties' => Property::query()
                    ->whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
            ];
        });

        $mostComplaintsLeastPropertiesMonth = $monthStats
            ->sort(function (array $a, array $b) {
                if ($a['complaints'] === $b['complaints']) {
                    return $a['properties'] <=> $b['properties'];
                }

                return $b['complaints'] <=> $a['complaints'];
            })
            ->first();

        return [
            'propertiesCount' => $propertiesCount,
            'availablePropertiesCount' => $availablePropertiesCount,
            'soldPropertiesCount' => $soldPropertiesCount,
            'complaintsCount' => $complaintsCount,
            'pendingComplaintsCount' => $pendingComplaintsCount,
            'resolvedComplaintsCount' => $resolvedComplaintsCount,
            'monthLabels' => $monthLabels,
            'usersMonthlyCounts' => $usersMonthlyCounts,
            'propertiesMonthlyCounts' => $propertiesMonthlyCounts,
            'mostComplaintsLeastPropertiesMonth' => $mostComplaintsLeastPropertiesMonth,
        ];
    }
}
