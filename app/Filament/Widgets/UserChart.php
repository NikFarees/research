<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\ChartWidget;

class UserChart extends ChartWidget
{
    protected ?string $heading = 'Users by Role';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $roles = ['admin', 'staff', 'user'];
        $counts = array_map(
            fn($role) => User::where('role', $role)->count(),
            $roles
        );

        return [
            'datasets' => [
                [
                    'label' => 'Users',
                    'data' => $counts,
                    'backgroundColor' => ['#f59e0b', '#3b82f6', '#10b981'],
                ],
            ],
            'labels' => $roles,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'datalabels' => [
                    'display' => true,
                    'anchor' => 'center',
                    'align' => 'center',
                    'offset' => 0,
                    'color' => '#ffffff',
                    'font' => [
                        'weight' => 'bold',
                        'size' => 13,
                    ],
                ],
            ],
        ];
    }
}
