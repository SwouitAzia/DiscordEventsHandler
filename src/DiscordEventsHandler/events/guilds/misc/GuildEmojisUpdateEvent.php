<?php

namespace DiscordEventsHandler\events\guilds\misc;

use Discord\Helpers\Collection;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with two Collections of Emoji objects when a guild’s emojis have been added/updated/deleted.
 * $oldEmojis may be empty if it was not cached or there were previously no emojis.
 */
class GuildEmojisUpdateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private Collection $newEmojis,
        private Collection $oldEmojis
    ) {}

    /**
     * @return Collection
     */
    public function getNewEmojis(): Collection {
        return $this->newEmojis;
    }

    /**
     * @return Collection
     */
    public function getOldEmojis(): Collection {
        return $this->oldEmojis;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}