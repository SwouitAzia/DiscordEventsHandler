<?php

namespace DiscordEventsHandler\events\messages;

use Discord\Parts\Channel\Message;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with Message objects when a message is updated in a guild or private channel.
 * The $message may be an instance of stdClass if it was partial, otherwise a Message.
 *
 * The old message may be null if storeMessages is not enabled or the message was sent
 * before the Bot was started.
 *
 * Discord does not provide a way to get message update history.
 */
class MessageUpdateEvent extends Event {
    public function __construct(
        private Message $newMessage,
        private ?Message $oldMessage
    ) {}

    public function getNewMessage(): Message {
        return $this->newMessage;
    }

    public function getOldMessage(): ?Message {
        return $this->oldMessage;
    }
}