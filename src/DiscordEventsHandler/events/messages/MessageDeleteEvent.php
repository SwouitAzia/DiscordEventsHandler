<?php

namespace DiscordEventsHandler\events\messages;

use DiscordEventsHandler\handlers\Event;

/**
 * Called with an old Message object or the raw payload when a message is deleted.
 * The Message object may be the raw payload if storeMessages is not enabled or the message
 * was sent before the Bot was started.
 *
 * Discord does not provide a way to get deleted messages.
 */
class MessageDeleteEvent extends Event {
    public function __construct(
        private object $message
    ) {}

    /**
     * @return object
     */
    public function getMessage(): object {
        return $this->message;
    }
}