<?php

namespace DiscordEventsHandler\events;

use Discord\Parts\Guild\CommandPermissions;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with an CommandPermissions object when an application command’s permissions are updated.
 */
class ApplicationCommandPermissionsUpdateEvent extends Event {
    public function __construct(
        private CommandPermissions $commandPermissions,
        private ?CommandPermissions $oldCommandPermissions
    ) {}

    /**
     * @return CommandPermissions
     */
    public function getCommandPermissions(): CommandPermissions {
        return $this->commandPermissions;
    }

    /**
     * @return CommandPermissions|null
     */
    public function getOldCommandPermissions(): ?CommandPermissions {
        return $this->oldCommandPermissions;
    }
}