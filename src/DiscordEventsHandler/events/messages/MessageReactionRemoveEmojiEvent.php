<?php

namespace DiscordEventsHandler\events\messages;

use Discord\Parts\WebSockets\MessageReaction;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with an object when all reactions of an emoji are removed from a message.
 *
 * Unlike Message Reaction Remove, this event contains no users or members.
 */
class MessageReactionRemoveEmojiEvent extends Event {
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