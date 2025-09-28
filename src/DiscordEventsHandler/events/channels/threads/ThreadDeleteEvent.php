<?php

namespace DiscordEventsHandler\events\channels\threads;

use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with an old Thread object when a thread relevant to the Bot is deleted.
 */
class ThreadDeleteEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private object $thread
    ) {}

    /**
     * @return object
     */
    public function getThread(): object {
        return $this->thread;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}