<?php

namespace DiscordEventsHandler\events\guilds\integrations;

use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a cached Guild object when a guild integration is updated.
 */
class GuildIntegrationsUpdateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private object $guild
    ) {}

    /**
     * @return object
     */
    public function getGuild(): object {
        return $this->guild;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}