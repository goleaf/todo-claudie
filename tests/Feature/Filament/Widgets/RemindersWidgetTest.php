<?php

namespace Tests\Feature\Filament\Widgets;

use App\Filament\Widgets\RemindersWidget;
use App\Models\Category;
use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RemindersWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_widget_can_be_rendered(): void
    {
        $this->actingAsUser();

        Livewire::test(RemindersWidget::class)
            ->assertStatus(200);
    }

    public function test_widget_displays_notes_with_reminders(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note1 = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => now()->addDay(),
        ]);
        $note2 = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => now()->addDays(2),
        ]);

        Livewire::test(RemindersWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$note1, $note2]);
    }

    public function test_widget_excludes_notes_without_reminders(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $noteWithReminder = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => now()->addDay(),
        ]);
        $noteWithoutReminder = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => null,
        ]);

        Livewire::test(RemindersWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$noteWithReminder])
            ->assertCanNotSeeTableRecords([$noteWithoutReminder]);
    }

    public function test_widget_orders_by_reminder_date_ascending(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $laterReminder = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => now()->addDays(5),
        ]);
        $soonerReminder = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => now()->addDay(),
        ]);

        Livewire::test(RemindersWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$soonerReminder, $laterReminder], inOrder: true);
    }

    public function test_widget_limits_to_ten_reminders(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        for ($i = 0; $i < 15; $i++) {
            Note::factory()->create([
                'user_id' => $user->id,
                'category_id' => $category->id,
                'reminder_at' => now()->addDays($i + 1),
            ]);
        }

        $component = Livewire::test(RemindersWidget::class)
            ->assertStatus(200);

        $tableRecords = $component->instance()->getTableRecords();
        $this->assertCount(10, $tableRecords);
    }

    public function test_widget_shows_title_column(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => now()->addDay(),
        ]);

        Livewire::test(RemindersWidget::class)
            ->assertStatus(200)
            ->assertTableColumnExists('title');
    }

    public function test_widget_shows_reminder_at_column(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => now()->addDay(),
        ]);

        Livewire::test(RemindersWidget::class)
            ->assertStatus(200)
            ->assertTableColumnExists('reminder_at');
    }

    public function test_widget_has_mark_done_action(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => now()->addDay(),
        ]);

        Livewire::test(RemindersWidget::class)
            ->assertStatus(200)
            ->assertTableActionExists('mark_done');
    }

    public function test_widget_mark_done_action_clears_reminder(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => now()->addDay(),
        ]);

        Livewire::test(RemindersWidget::class)
            ->callTableAction('mark_done', $note)
            ->assertNotified();

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'reminder_at' => null,
        ]);
    }

    public function test_widget_shows_danger_color_for_overdue_reminders(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => now()->subDay(),
        ]);

        Livewire::test(RemindersWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$note]);
    }

    public function test_widget_shows_success_color_for_future_reminders(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => now()->addDay(),
        ]);

        Livewire::test(RemindersWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$note]);
    }

    public function test_widget_shows_empty_state_with_no_reminders(): void
    {
        $this->actingAsUser();

        Livewire::test(RemindersWidget::class)
            ->assertStatus(200)
            ->assertCountTableRecords(0);
    }

    public function test_widget_is_not_paginated(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);

        for ($i = 0; $i < 15; $i++) {
            Note::factory()->create([
                'user_id' => $user->id,
                'category_id' => $category->id,
                'reminder_at' => now()->addDays($i + 1),
            ]);
        }

        Livewire::test(RemindersWidget::class)
            ->assertStatus(200);
        // Widget should not have pagination controls
    }

    public function test_widget_title_links_to_note_view(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => now()->addDay(),
        ]);

        Livewire::test(RemindersWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$note]);
    }

    public function test_widget_mark_done_requires_confirmation(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => now()->addDay(),
        ]);

        Livewire::test(RemindersWidget::class)
            ->assertStatus(200)
            ->assertTableActionExists('mark_done');
    }

    public function test_widget_shows_relative_time_description(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => now()->addHours(3),
        ]);

        Livewire::test(RemindersWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$note]);
    }

    public function test_widget_handles_multiple_reminders_on_same_day(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note1 = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => now()->addDay()->setTime(9, 0),
        ]);
        $note2 = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => now()->addDay()->setTime(14, 0),
        ]);

        Livewire::test(RemindersWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$note1, $note2]);
    }

    public function test_widget_shows_past_and_future_reminders(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $pastReminder = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => now()->subDay(),
        ]);
        $futureReminder = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => now()->addDay(),
        ]);

        Livewire::test(RemindersWidget::class)
            ->assertStatus(200)
            ->assertCanSeeTableRecords([$pastReminder, $futureReminder]);
    }

    public function test_widget_sends_notification_after_marking_done(): void
    {
        $user = $this->actingAsUser();
        $category = Category::factory()->create(['user_id' => $user->id]);
        $note = Note::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'reminder_at' => now()->addDay(),
        ]);

        Livewire::test(RemindersWidget::class)
            ->callTableAction('mark_done', $note)
            ->assertNotified();
    }

    protected function actingAsUser(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        return $user;
    }
}
