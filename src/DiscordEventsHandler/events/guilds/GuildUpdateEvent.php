<?php

namespace DiscordEventsHandler\events\guilds;

use Discord\Parts\Guild\Guild;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with two Guild objects when a guild is updated.
 */
class GuildUpdateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private Guild $newGuild,
        private ?Guild $oldGuild
    ) {}

    /**
     * @return Guild
     */
    public function getNewGuild(): Guild {
        return $this->newGuild;
    }

    /**
     * @return Guild|null
     */
    public function getOldGuild(): ?Guild {
        return $this->oldGuild;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}