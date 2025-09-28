<?php

namespace DiscordEventsHandler\events\guilds\roles;

use Discord\Parts\Guild\Role;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a Role object when a role is created in a guild.
 */
class GuildRoleCreateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private Role $role
    ) {}

    /**
     * @return Role
     */
    public function getRole(): Role {
        return $this->role;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}