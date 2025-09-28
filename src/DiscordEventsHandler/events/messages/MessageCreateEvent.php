<?php

namespace DiscordEventsHandler\events\messages;

use Discord\Parts\Channel\Message;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a Message object when a message is sent in a guild or private channel.
 */
class MessageCreateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private Message $message
    ) {}

    /**
     * @return Message
     */
    public function getMessage(): Message {
        return $this->message;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}