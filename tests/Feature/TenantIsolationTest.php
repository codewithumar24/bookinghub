<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Verifies the multi-tenant guarantee from the spec's quality bar: once a
 * tenant context is set, Eloquent queries for tenant-scoped models must only
 * ever return rows belonging to that business. A leak here is a security bug.
 */
class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    private function makeBusinessWithService(string $name): array
    {
        $owner = User::factory()->create();
        $category = Category::create(['name' => $name.' Cat', 'slug' => \Illuminate\Support\Str::slug($name).'-cat']);
        $business = Business::create([
            'owner_id' => $owner->id,
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name),
            'category_id' => $category->id,
            'status' => 'active',
            'timezone' => 'UTC',
            'currency' => 'USD',
        ]);

        // Insert the service without the global scope so we control business_id.
        $service = TenantContext::withoutScope(function () use ($business) {
            return Service::create([
                'business_id' => $business->id,
                'name' => 'Service for '.$business->name,
                'slug' => 'svc-'.$business->id,
                'duration_min' => 30,
                'price' => 5000,
                'is_active' => true,
            ]);
        });

        return [$business, $service];
    }

    public function test_services_are_scoped_to_the_active_tenant(): void
    {
        [$businessA, $serviceA] = $this->makeBusinessWithService('Alpha Studio');
        [$businessB, $serviceB] = $this->makeBusinessWithService('Bravo Studio');

        // Enter tenant A.
        TenantContext::set($businessA->id);

        $visible = Service::query()->get();

        $this->assertTrue($visible->contains($serviceA), 'Tenant A should see its own service.');
        $this->assertFalse($visible->contains($serviceB), 'Tenant A must NOT see tenant B\'s service.');

        TenantContext::clear();
    }

    public function test_without_scope_bypasses_isolation_for_admin_tasks(): void
    {
        [$businessA] = $this->makeBusinessWithService('Alpha Studio');
        [$businessB] = $this->makeBusinessWithService('Bravo Studio');

        TenantContext::set($businessA->id);

        $all = TenantContext::withoutScope(fn () => Service::query()->get());

        $this->assertGreaterThanOrEqual(2, $all->count(), 'withoutScope should reveal every tenant\'s rows.');

        TenantContext::clear();
    }

    public function test_new_services_inherit_the_active_business_id(): void
    {
        [$businessA] = $this->makeBusinessWithService('Alpha Studio');

        TenantContext::set($businessA->id);

        $service = Service::create([
            'name' => 'Auto-scoped Service',
            'slug' => 'auto-scoped',
            'duration_min' => 45,
            'price' => 7500,
            'is_active' => true,
        ]);

        $this->assertSame($businessA->id, $service->business_id, 'business_id should be auto-filled from tenant context.');

        TenantContext::clear();
    }
}
