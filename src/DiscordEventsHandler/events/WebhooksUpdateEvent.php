<?php

namespace DiscordEventsHandler\events;

use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a Guild and Channel object when a guild channel’s webhooks are is created, updated, or deleted.
 */
class WebhooksUpdateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private object $guild,
        private object $channel
    ) {}

    /**
     * @return object
     */
    public function getGuild(): object {
        return $this->guild;
    }

    /**
     * @return object
     */
    public function getChannel(): object {
        return $this->channel;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}