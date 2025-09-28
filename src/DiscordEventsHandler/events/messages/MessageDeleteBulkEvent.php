<?php

namespace DiscordEventsHandler\events\messages;

use Discord\Helpers\Collection;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a Collection of old Message objects or the raw payload when bulk messages are deleted.
 * The Message object may be the raw payload if storeMessages is not enabled
 * or the message was sent before the Bot was started.
 *
 * Discord does not provide a way to get deleted messages.
 */
class MessageDeleteBulkEvent extends Event {
    public function __construct(
        private Collection $messages
    ) {}

    /**
     * @return Collection
     */
    public function getMessages(): Collection {
        return $this->messages;
    }
}