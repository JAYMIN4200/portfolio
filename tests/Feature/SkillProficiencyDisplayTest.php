<?php

namespace Tests\Feature;

use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkillProficiencyDisplayTest extends TestCase
{
    use RefreshDatabase;

    public function test_zero_proficiency_skill_only_shows_its_name(): void
    {
        $skill = Skill::create([
            'name' => 'Git',
            'category' => 'Tools',
            'proficiency' => 0,
        ]);

        $html = view('components.frontend.skill-bar', ['skill' => $skill])->render();

        $this->assertStringContainsString('Git', $html);
        $this->assertStringNotContainsString('data-skill-bar', $html);
        $this->assertStringNotContainsString('0%', $html);
    }

    public function test_positive_proficiency_skill_shows_percentage_and_bar(): void
    {
        $skill = Skill::create([
            'name' => 'PHP',
            'category' => 'Languages',
            'proficiency' => 85,
        ]);

        $html = view('components.frontend.skill-bar', ['skill' => $skill])->render();

        $this->assertStringContainsString('85%', $html);
        $this->assertStringContainsString('data-target-width="85"', $html);
    }
}
