<?php

namespace DiscordEventsHandler\events\guilds;

use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a Guild object in one of the following situations :
 * - When the Bot is first starting and the guilds are becoming available. (unless the listener is put inside after ‘init’ event)
 * - When a guild was unavailable and is now available due to an outage.
 * - When the Bot joins a new guild.
 */
class GuildCreateEvent extends Event {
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