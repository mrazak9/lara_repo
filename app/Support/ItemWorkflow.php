<?php

namespace App\Support;

use App\Enums\WorkflowState;

class ItemWorkflow
{
    /**
     * @return array<string, list<WorkflowState>>
     */
    public static function transitionMap(): array
    {
        return [
            WorkflowState::Draft->value => [WorkflowState::Submitted],
            WorkflowState::Submitted->value => [WorkflowState::InReview, WorkflowState::NeedsRevision],
            WorkflowState::InReview->value => [WorkflowState::Approved, WorkflowState::NeedsRevision, WorkflowState::Rejected],
            WorkflowState::Approved->value => [WorkflowState::InEdit, WorkflowState::Published],
            WorkflowState::InEdit->value => [WorkflowState::Published, WorkflowState::NeedsRevision],
            WorkflowState::NeedsRevision->value => [WorkflowState::Submitted, WorkflowState::Rejected],
            WorkflowState::Rejected->value => [WorkflowState::Draft],
            WorkflowState::Published->value => [WorkflowState::Withdrawn],
            WorkflowState::Withdrawn->value => [],
        ];
    }

    public static function canTransition(WorkflowState $from, WorkflowState $to): bool
    {
        $allowedTargets = self::transitionMap()[$from->value] ?? [];

        foreach ($allowedTargets as $target) {
            if ($target === $to) {
                return true;
            }
        }

        return false;
    }
}
