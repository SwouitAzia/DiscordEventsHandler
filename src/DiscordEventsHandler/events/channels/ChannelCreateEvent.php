<?php

namespace DiscordEventsHandler\events\channels;

use Discord\Parts\Channel\Channel;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a Channel object when a new channel is created, relevant to the Bot.
 */
class ChannelCreateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private Channel $channel
    ) {}

    /**
     * @return Channel
     */
    public function getChannel(): Channel {
        return $this->channel;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}