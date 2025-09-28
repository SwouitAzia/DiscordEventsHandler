<?php


namespace DiscordEventsHandler\events\automoderation;

use Discord\Parts\Guild\AutoModeration\Rule;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a Rule object when an auto moderation rule is deleted.
 */
class AutoModerationRuleDeleteEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private Rule $rule
    ) {}

    /**
     * @return Rule
     */
    public function getRule(): Rule {
        return $this->rule;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}