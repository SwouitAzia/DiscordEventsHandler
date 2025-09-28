<?php

namespace DiscordEventsHandler\events\guilds\roles;

use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a Role object when a role is deleted in a guild.
 *
 * $role may return Role object if it was cached.
 */
class GuildRoleDeleteEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private object $role
    ) {}

    /**
     * @return object
     */
    public function getRole(): object {
        return $this->role;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}