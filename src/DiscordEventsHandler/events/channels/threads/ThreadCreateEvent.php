<?php

namespace DiscordEventsHandler\events\channels\threads;

use Discord\Parts\Thread\Thread;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a Thread object when a thread is created, relevant to the Bot.
 */
class ThreadCreateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private Thread $thread
    ) {}

    /**
     * @return Thread
     */
    public function getThread(): Thread {
        return $this->thread;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}