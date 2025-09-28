<?php

namespace DiscordEventsHandler\events\channels\threads;

use Discord\Parts\Thread\Thread;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a Thread object when a thread is updated.
 */
class ThreadUpdateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private Thread $newThread,
        private ?Thread $oldThread
    ) {}

    /**
     * @return Thread
     */
    public function getNewThread(): Thread {
        return $this->newThread;
    }

    /**
     * @return Thread|null
     */
    public function getOldThread(): ?Thread {
        return $this->oldThread;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}