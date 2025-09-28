<?php

namespace DiscordEventsHandler\events\guilds\roles;

use Discord\Parts\Guild\Role;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with two Role objects when a role is updated in a guild.
 */
class GuildRoleUpdateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private Role $newRole,
        private ?Role $oldRole
    ) {}

    /**
     * @return Role
     */
    public function getNewRole(): Role {
        return $this->newRole;
    }

    /**
     * @return Role|null
     */
    public function getOldRole(): ?Role {
        return $this->oldRole;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}