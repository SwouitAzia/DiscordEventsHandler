<?php

namespace DiscordEventsHandler\events\guilds\integrations;

use Discord\Parts\Guild\Integration;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with an Integration object when a integration is updated in a guild.
 */
class IntegrationUpdateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private Integration $newIntegration,
        private ?Integration $oldIntegration
    ) {}

    /**
     * @return Integration
     */
    public function getNewIntegration(): Integration {
        return $this->newIntegration;
    }

    /**
     * @return Integration|null
     */
    public function getOldIntegration(): ?Integration {
        return $this->oldIntegration;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}