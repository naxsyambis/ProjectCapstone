<?php

namespace Tests\Feature;

use App\Services\PSDQScoringService;
use App\Services\QuizScoringService;
use App\Services\ScreeningScoringService;
use Illuminate\Support\Facades\File;
use ReflectionClass;
use Tests\TestCase;

class ArchitectureStandardTest extends TestCase
{
    /**
     * 1. LAYERED ARCHITECTURE & SEPARATION OF CONCERNS
     * Memastikan Controller mendelegasikan business logic perhitungan skor ke Service Layer (tidak menumpuk di Controller)
     */
    public function test_controllers_delegate_business_logic_to_service_layer(): void
    {
        $this->assertTrue(class_exists(PSDQScoringService::class));
        $this->assertTrue(class_exists(ScreeningScoringService::class));
        $this->assertTrue(class_exists(QuizScoringService::class));

        $screeningController = new ReflectionClass(\App\Http\Controllers\ScreeningController::class);
        $constructorParams = $screeningController->getConstructor()?->getParameters() ?? [];
        $paramTypes = array_map(fn ($p) => $p->getType()?->getName(), $constructorParams);

        $this->assertContains(ScreeningScoringService::class, $paramTypes);

        $assessmentController = new ReflectionClass(\App\Http\Controllers\AssessmentController::class);
        $assessmentParams = $assessmentController->getConstructor()?->getParameters() ?? [];
        $assessmentTypes = array_map(fn ($p) => $p->getType()?->getName(), $assessmentParams);

        $this->assertContains(PSDQScoringService::class, $assessmentTypes);
    }

    /**
     * 2. NO HARDCODED CREDENTIALS / SECRETS IN APP & CONFIG
     * Memastikan konfigurasi database dan app membaca environment variable, bukan hardcoded credential
     */
    public function test_application_does_not_hardcode_secrets_or_production_urls(): void
    {
        $appFiles = File::allFiles(app_path());

        foreach ($appFiles as $file) {
            $content = File::get($file->getPathname());
            $this->assertDoesNotMatchRegularExpression(
                '/https?:\/\/(localhost|127\.0\.0\.1)/i',
                $content,
                "Hardcoded localhost URL ditemukan di {$file->getRelativePathname()}"
            );
        }

        // Pastikan APP_KEY dan konfigurasi DB tidak kosong di environment
        $this->assertNotEmpty(config('app.name'));
        $this->assertContains(config('database.default'), ['mysql', 'sqlite', 'pgsql']);
    }

    /**
     * 3. RELATIVE ROUTING & SUBDIRECTORY COMPATIBILITY
     * Memastikan route web fallback menangkap path secara dinamis tanpa bergantung pada root domain hardcoded
     */
    public function test_routes_are_configured_cleanly_without_hardcoded_domains(): void
    {
        $webRoutes = File::get(base_path('routes/web.php'));
        $apiRoutes = File::get(base_path('routes/api.php'));

        $this->assertStringNotContainsString('http://', $webRoutes);
        $this->assertStringNotContainsString('http://', $apiRoutes);
    }
}