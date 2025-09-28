<?php

namespace DiscordEventsHandler\events\guilds\integrations;

use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with an old Integration object when a integration is deleted from a guild.
 */
class IntegrationDeleteEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private object $integration
    ) {}

    /**
     * @return object
     */
    public function getIntegration(): object {
        return $this->integration;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}