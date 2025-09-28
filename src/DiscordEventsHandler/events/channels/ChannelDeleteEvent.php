<?php

namespace DiscordEventsHandler\events\channels;

use Discord\Parts\Channel\Channel;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a Channel object when a channel relevant to the Bot is deleted.
 */
class ChannelDeleteEvent extends Event {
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