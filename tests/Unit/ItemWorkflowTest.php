<?php

namespace Tests\Unit;

use App\Enums\WorkflowState;
use App\Support\ItemWorkflow;
use PHPUnit\Framework\TestCase;

class ItemWorkflowTest extends TestCase
{
    public function test_allows_valid_transition_from_draft_to_submitted(): void
    {
        $this->assertTrue(ItemWorkflow::canTransition(WorkflowState::Draft, WorkflowState::Submitted));
    }

    public function test_rejects_invalid_transition_from_draft_to_published(): void
    {
        $this->assertFalse(ItemWorkflow::canTransition(WorkflowState::Draft, WorkflowState::Published));
    }
}

