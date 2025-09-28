<?php

namespace DiscordEventsHandler\events\messages;

use Discord\Parts\WebSockets\MessageReaction;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a MessageReaction object when a user removes a reaction from a message.
 */
class MessageReactionRemoveEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private MessageReaction $messageReaction
    ) {}

    public function getMessageReaction(): MessageReaction {
        return $this->messageReaction;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}