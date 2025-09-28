<?php


namespace DiscordEventsHandler\events\automoderation;

use DiscordEventsHandler\handlers\Event;
use Discord\Parts\WebSockets\AutoModerationActionExecution;

/**
 * Called with an AutoModerationActionExecution object when an auto moderation rule is
 * triggered and an action is executed (e.g. when a message is blocked).
 */
class AutoModerationActionExecutionEvent extends Event {
    public function __construct(
        private AutoModerationActionExecution $actionExecution
    ) {}

    /**
     * @return AutoModerationActionExecution
     */
    public function getActionExecution(): AutoModerationActionExecution {
        return $this->actionExecution;
    }
}