<?php

namespace Tests\Feature\Admin;

use App\Filament\Widgets\PdgalleryimageChart;
use App\Filament\Widgets\PdlocationChart;
use App\Filament\Widgets\UserChart;
use App\Models\Pdgalleryimage;
use App\Models\Pdlocation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use ReflectionMethod;
use Tests\TestCase;

class DashboardChartTest extends TestCase
{
    use RefreshDatabase;

    public static function charts(): array
    {
        return [
            'users' => [UserChart::class, User::class],
            'locations' => [PdlocationChart::class, Pdlocation::class],
            'images' => [PdgalleryimageChart::class, Pdgalleryimage::class],
        ];
    }

    #[DataProvider('charts')]
    public function test_chart_counts_new_records_per_week(string $widget, string $model): void
    {
        // The charts end at midnight, so records created today by nested factories do not count.
        $model::factory()->count(2)->create(['created_at' => now()->subDays(10)]);
        $model::factory()->create(['created_at' => now()->subDays(200)]);

        $data = (new ReflectionMethod($widget, 'getData'))->invoke(new $widget());

        $this->assertSame(2, (int) $data['datasets'][0]['data']->sum());
        $this->assertSame($data['labels']->count(), $data['datasets'][0]['data']->count());
        $this->assertGreaterThanOrEqual(17, $data['labels']->count());
    }
}
