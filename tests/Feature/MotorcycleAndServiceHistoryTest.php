<?php

namespace Tests\Feature;

use App\Models\ServiceHistory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MotorcycleAndServiceHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_manage_only_their_own_motorcycles(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownedMotorcycle = $owner->motorcycles()->create([
            'brand' => 'Honda',
            'model' => 'Beat',
            'year' => 2024,
            'current_km' => 1200,
        ]);
        $otherMotorcycle = $otherUser->motorcycles()->create([
            'brand' => 'Yamaha',
            'model' => 'NMAX',
            'year' => 2023,
            'current_km' => 3000,
        ]);

        $this->actingAs($owner)
            ->get(route('motorcycles.index'))
            ->assertOk()
            ->assertSee('Honda')
            ->assertDontSee('Yamaha');

        $this->actingAs($owner)
            ->get(route('motorcycles.edit', $otherMotorcycle))
            ->assertNotFound();

        $this->actingAs($owner)
            ->put(route('motorcycles.update', $otherMotorcycle), [
                'brand' => 'Honda',
                'model' => 'Vario',
                'year' => 2025,
                'current_km' => 100,
            ])
            ->assertNotFound();

        $this->actingAs($owner)
            ->delete(route('motorcycles.destroy', $otherMotorcycle))
            ->assertNotFound();

        $this->actingAs($owner)
            ->post(route('motorcycles.store'), [
                'brand' => 'Suzuki',
                'model' => 'Nex',
                'year' => 2022,
                'license_plate' => 'AB 1234 CD',
                'current_km' => 500,
                'user_id' => $otherUser->getKey(),
            ])
            ->assertRedirect(route('motorcycles.index'));

        $this->assertDatabaseHas('motorcycles', [
            'id' => $ownedMotorcycle->getKey(),
            'user_id' => $owner->getKey(),
        ]);
        $this->assertDatabaseHas('motorcycles', [
            'brand' => 'Suzuki',
            'user_id' => $owner->getKey(),
        ]);

        $this->actingAs($owner)
            ->put(route('motorcycles.update', $ownedMotorcycle), [
                'brand' => 'Honda',
                'model' => 'Beat Deluxe',
                'year' => 2024,
                'current_km' => 1500,
            ])
            ->assertRedirect(route('motorcycles.index'));

        $this->assertDatabaseHas('motorcycles', [
            'id' => $ownedMotorcycle->getKey(),
            'model' => 'Beat Deluxe',
            'current_km' => 1500,
        ]);

        $this->actingAs($owner)
            ->delete(route('motorcycles.destroy', $ownedMotorcycle))
            ->assertRedirect(route('motorcycles.index'));

        $this->assertDatabaseMissing('motorcycles', ['id' => $ownedMotorcycle->getKey()]);
    }

    public function test_users_can_manage_service_histories_for_their_own_motorcycles(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $motorcycle = $owner->motorcycles()->create([
            'brand' => 'Honda',
            'model' => 'Beat',
            'year' => 2024,
            'current_km' => 1200,
        ]);
        $otherMotorcycle = $otherUser->motorcycles()->create([
            'brand' => 'Yamaha',
            'model' => 'NMAX',
            'year' => 2023,
            'current_km' => 3000,
        ]);
        $otherHistory = $otherMotorcycle->serviceHistories()->create([
            'service_date' => '2026-01-01',
            'km' => 1000,
            'service_type' => 'Ganti oli',
            'cost' => 75000,
        ]);

        $this->actingAs($owner)
            ->get(route('motorcycles.service-histories.create', $otherMotorcycle))
            ->assertNotFound();

        $this->actingAs($owner)
            ->post(route('motorcycles.service-histories.store', $otherMotorcycle), $this->validServiceHistory())
            ->assertNotFound();

        $this->actingAs($owner)
            ->get(route('motorcycles.service-histories.edit', [$otherMotorcycle, $otherHistory]))
            ->assertNotFound();

        $this->actingAs($owner)
            ->put(route('motorcycles.service-histories.update', [$otherMotorcycle, $otherHistory]), $this->validServiceHistory())
            ->assertNotFound();

        $this->actingAs($owner)
            ->delete(route('motorcycles.service-histories.destroy', [$otherMotorcycle, $otherHistory]))
            ->assertNotFound();

        $this->actingAs($owner)
            ->post(route('motorcycles.service-histories.store', $motorcycle), $this->validServiceHistory())
            ->assertRedirect(route('service-histories.index'));

        $history = $motorcycle->serviceHistories()->firstOrFail();
        $this->assertDatabaseHas('service_histories', [
            'id' => $history->getKey(),
            'service_type' => 'Servis berkala',
            'km' => 1300,
            'cost' => 125000,
        ]);

        $this->actingAs($owner)
            ->get(route('service-histories.index'))
            ->assertOk()
            ->assertSee('Servis berkala')
            ->assertDontSee('Yamaha')
            ->assertDontSee('Ganti oli');

        $this->actingAs($owner)
            ->put(route('motorcycles.service-histories.update', [$motorcycle, $history]), [
                ...$this->validServiceHistory(),
                'service_type' => 'Ganti oli dan filter',
            ])
            ->assertRedirect(route('service-histories.index'));

        $this->assertDatabaseHas('service_histories', [
            'id' => $history->getKey(),
            'service_type' => 'Ganti oli dan filter',
        ]);

        $this->actingAs($owner)
            ->delete(route('motorcycles.service-histories.destroy', [$motorcycle, $history]))
            ->assertRedirect(route('service-histories.index'));

        $this->assertDatabaseMissing('service_histories', ['id' => $history->getKey()]);
        $this->assertDatabaseHas('service_histories', ['id' => $otherHistory->getKey()]);
    }

    public function test_motorcycle_and_service_history_inputs_are_validated(): void
    {
        $user = User::factory()->create();
        $motorcycle = $user->motorcycles()->create([
            'brand' => 'Honda',
            'model' => 'Beat',
            'year' => 2024,
            'current_km' => 1200,
        ]);

        $this->actingAs($user)
            ->post(route('motorcycles.store'), [
                'brand' => '',
                'model' => 'Beat',
                'year' => 1800,
                'current_km' => -1,
            ])
            ->assertSessionHasErrors(['brand', 'year', 'current_km']);

        $this->actingAs($user)
            ->post(route('motorcycles.service-histories.store', $motorcycle), [
                ...$this->validServiceHistory(),
                'service_date' => now()->addDay()->toDateString(),
                'km' => -1,
                'cost' => -1,
            ])
            ->assertSessionHasErrors(['service_date', 'km', 'cost']);

        $this->assertSame(0, ServiceHistory::count());
    }

    public function test_next_service_date_is_calculated_without_month_overflow(): void
    {
        $user = User::factory()->create();
        $motorcycle = $user->motorcycles()->create([
            'brand' => 'Honda',
            'model' => 'Beat',
            'year' => 2024,
            'current_km' => 1200,
        ]);

        $schedule = $motorcycle->maintenanceSchedules()->create([
            'item_name' => 'Ganti oli',
            'interval_months' => 1,
            'last_service_km' => 1000,
            'last_service_date' => '2026-01-31',
        ]);

        $this->assertSame('2026-02-28', $schedule->nextDueDate()->toDateString());
    }

    public function test_mark_serviced_resets_the_next_service_date_to_today(): void
    {
        Carbon::setTestNow('2026-12-20');

        $user = User::factory()->create();
        $motorcycle = $user->motorcycles()->create([
            'brand' => 'Honda',
            'model' => 'Beat',
            'year' => 2024,
            'current_km' => 1500,
        ]);
        $schedule = $motorcycle->maintenanceSchedules()->create([
            'item_name' => 'Ganti oli',
            'interval_months' => 3,
            'last_service_km' => 1000,
            'last_service_date' => '2026-09-20',
        ]);
        $otherSchedule = $motorcycle->maintenanceSchedules()->create([
            'item_name' => 'Ganti ban',
            'interval_km' => 5000,
            'last_service_km' => 900,
            'last_service_date' => '2026-08-20',
        ]);

        $this->actingAs($user)
            ->patch(route('schedules.serviced', $schedule), ['km' => 1500])
            ->assertRedirect();

        $schedule->refresh();
        $otherSchedule->refresh();
        $motorcycle->refresh();
        $this->assertSame('2026-12-20', $schedule->last_service_date->toDateString());
        $this->assertSame('2027-03-20', $schedule->nextDueDate()->toDateString());
        $this->assertSame(1500, $schedule->last_service_km);
        $this->assertSame('2026-12-20', $otherSchedule->last_service_date->toDateString());
        $this->assertSame(1500, $otherSchedule->last_service_km);
        $this->assertSame(6500, $otherSchedule->nextDueKm());
        $this->assertSame(1500, $motorcycle->current_km);
        $this->assertDatabaseHas('service_histories', [
            'motorcycle_id' => $motorcycle->id,
            'service_date' => '2026-12-20 00:00:00',
            'km' => 1500,
            'service_type' => 'Ganti oli',
            'cost' => 0,
        ]);

        Carbon::setTestNow();
    }

    public function test_admin_motor_is_visible_to_assigned_user_and_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'user']);

        $this->actingAs($admin)
            ->post(route('motorcycles.store'), [
                'user_id' => $owner->id,
                'brand' => 'Honda',
                'model' => 'Vario',
                'year' => 2025,
                'license_plate' => 'AB 1234 CD',
                'current_km' => 500,
            ])
            ->assertRedirect(route('motorcycles.index'));

        $motorcycle = $owner->motorcycles()->firstOrFail();

        $this->actingAs($admin)
            ->get(route('motorcycles.index'))
            ->assertOk()
            ->assertSee('Honda Vario')
            ->assertSee($owner->name);

        $this->actingAs($owner)
            ->get(route('motorcycles.index'))
            ->assertOk()
            ->assertSee('Honda Vario');

        $this->actingAs($admin)
            ->post(route('motorcycles.service-histories.store', $motorcycle), [
                'service_date' => '2026-12-20',
                'km' => 500,
                'service_type' => 'Servis berkala',
                'replaced_parts' => 'Oli mesin',
                'cost' => 125000,
            ])
            ->assertRedirect(route('service-histories.index'));

        $this->actingAs($owner)
            ->get(route('service-histories.index'))
            ->assertOk()
            ->assertSee('Servis berkala');
    }

    private function validServiceHistory(): array
    {
        return [
            'service_date' => '2026-01-01',
            'km' => 1300,
            'service_type' => 'Servis berkala',
            'replaced_parts' => 'Oli mesin',
            'cost' => 125000,
        ];
    }
}
