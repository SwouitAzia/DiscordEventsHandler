<?php

namespace DiscordEventsHandler\events\guilds\misc;

use Discord\Helpers\Collection;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with two Collections of Sticker objects when a guild’s stickers have been added/updated/deleted.
 * $oldStickers may be empty if it was not cached or there were previously no stickers.
 */
class GuildStickersUpdateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private Collection $newStickers,
        private Collection $oldStickers
    ) {}

    /**
     * @return Collection
     */
    public function getNewStickers(): Collection {
        return $this->newStickers;
    }

    /**
     * @return Collection
     */
    public function getOldStickers(): Collection {
        return $this->oldStickers;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}