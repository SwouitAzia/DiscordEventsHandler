<?php

namespace DiscordEventsHandler\events\channels\threads;

use Discord\Parts\Thread\Thread;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a Thread object when anyone is added to or removed from a thread.
 *
 * If the Bot does not have the Intents::GUILD_MEMBERS , then this event will
 * only be called if the Bot was added to or removed from the thread.
 */
class ThreadMembersUpdateEvent extends Event {
    public function __construct(
        private Thread $thread
    ) {}

    /**
     * @return Thread
     */
    public function getThread(): Thread {
        return $this->thread;
    }
}