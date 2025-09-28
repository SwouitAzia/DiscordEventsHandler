<?php

namespace DiscordEventsHandler\events\guilds\bans;

use Discord\Parts\Guild\Ban;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a Ban object when a member is banned from a guild.
 */
class GuildBanAddEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private Ban $ban
    ) {}

    /**
     * @return Ban
     */
    public function getBan(): Ban {
        return $this->ban;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}