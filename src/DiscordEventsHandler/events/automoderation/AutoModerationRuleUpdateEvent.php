<?php


namespace DiscordEventsHandler\events\automoderation;

use Discord\Parts\Guild\AutoModeration\Rule;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a Rule object when an auto moderation rule is updated.
 */
class AutoModerationRuleUpdateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private Rule $rule,
        private ?Rule $oldRule
    ) {}

    /**
     * @return Rule
     */
    public function getRule(): Rule {
        return $this->rule;
    }

    /**
     * @return Rule|null
     */
    public function getOldRule(): ?Rule {
        return $this->oldRule;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}