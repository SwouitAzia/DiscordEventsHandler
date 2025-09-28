<?php

namespace DiscordEventsHandler\events\guilds\scheduledevents;

use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called when a user has unsubscribed from a scheduled event in a guild.
 */
class GuildScheduledEventUserRemoveEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private mixed $data
    ) {}

    /**
     * @return mixed
     */
    public function getData(): mixed {
        return $this->data;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}