<?php

namespace DiscordEventsHandler\events\channels\threads;

use Discord\Helpers\Collection;
use DiscordEventsHandler\handlers\Event;

/**
 * Called when list of threads are synced.
 */
class ThreadListSyncEvent extends Event {
    public function __construct(
        private Collection $threads
    ) {}

    /**
     * @return Collection
     */
    public function getThreads(): Collection {
        return $this->threads;
    }
}