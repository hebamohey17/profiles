<?php

namespace Tests\Unit;

use App\Models\Section;
use Tests\TestCase;

class SectionTest extends TestCase
{
    public function test_title_for_type_returns_section_title_when_exists(): void
    {
        Section::create(['type' => 'education', 'title' => 'Education']);

        $this->assertSame('Education', Section::titleForType('education'));
    }

    public function test_title_for_type_returns_fallback_when_section_missing(): void
    {
        $this->assertSame('Education', Section::titleForType('education', 'Education'));
    }

    public function test_title_for_type_returns_ucfirst_type_when_no_fallback(): void
    {
        $this->assertSame('Unknown', Section::titleForType('unknown'));
    }
}
