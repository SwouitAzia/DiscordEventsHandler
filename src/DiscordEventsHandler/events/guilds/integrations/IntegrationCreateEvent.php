<?php

namespace DiscordEventsHandler\events\guilds\integrations;

use Discord\Parts\Guild\Integration;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with an Integration object when an integration is created in a guild.
 */
class IntegrationCreateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private Integration $integration
    ) {}

    /**
     * @return Integration
     */
    public function getIntegration(): Integration {
        return $this->integration;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}