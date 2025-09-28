<?php

namespace DiscordEventsHandler\events\guilds;

use DiscordEventsHandler\handlers\Event;

/**
 * Called with a Guild object in one of the following situations:
 * - The Bot was removed from a guild.
 * - The guild is unavailable due to an outage.
 */
class GuildDeleteEvent extends Event {
    public function __construct(
        private object $guild,
        private bool $unavailable
    ) {}

    /**
     * @return object
     */
    public function getGuild(): object {
        return $this->guild;
    }

    /**
     * @return bool
     */
    public function isUnavailable(): bool {
        return $this->unavailable;
    }
}