<?php

namespace DiscordEventsHandler\events\channels;

use DiscordEventsHandler\handlers\Event;

/**
 * Called with an object when a message is pinned or unpinned in a text channel.
 *
 * This is not sent when a pinned message is deleted.
 */
class ChannelPinsUpdateEvent extends Event {
    public function __construct(
        private mixed $pins
    ) {}

    /**
     * @return mixed
     */
    public function getPins(): mixed {
        return $this->pins;
    }
}