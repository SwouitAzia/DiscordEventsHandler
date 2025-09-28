<?php

namespace DiscordEventsHandler\events\messages;

use Discord\Parts\WebSockets\MessageReaction;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a MessageReaction object when all reactions are removed from a message.
 *
 * Note that only the fields relating to the message, channel and guild will be filled.
 */
class MessageReactionRemoveAllEvent extends Event {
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