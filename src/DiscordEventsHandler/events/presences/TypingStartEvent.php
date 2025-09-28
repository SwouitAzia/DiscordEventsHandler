<?php

namespace DiscordEventsHandler\events\presences;

use Discord\Parts\WebSockets\TypingStart;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a TypingStart object when a user starts typing in a channel.
 */
class TypingStartEvent extends Event {
    public function __construct(
        private TypingStart $typingStart
    ) {}

    /**
     * @return TypingStart
     */
    public function getTypingStart(): TypingStart {
        return $this->typingStart;
    }
}