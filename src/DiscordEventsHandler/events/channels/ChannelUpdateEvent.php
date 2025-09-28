<?php

namespace DiscordEventsHandler\events\channels;

use Discord\Parts\Channel\Channel;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with two Channel objects when a channel is updated.
 */
class ChannelUpdateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private Channel $newChannel,
        private ?Channel $oldChannel
    ) {}

    /**
     * @return Channel
     */
    public function getNewChannel(): Channel {
        return $this->newChannel;
    }

    /**
     * @return Channel|null
     */
    public function getOldChannel(): ?Channel {
        return $this->oldChannel;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}