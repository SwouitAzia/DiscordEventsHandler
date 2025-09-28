<?php

namespace DiscordEventsHandler\events\presences;

use Discord\Parts\User\User;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with a User object when the Bot’s user properties change.
 */
class BotUserUpdateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private User $newUser,
        private ?User $oldUser
    ) {}

    /**
     * @return User
     */
    public function getNewUser(): User {
        return $this->newUser;
    }

    /**
     * @return User|null
     */
    public function getOldUser(): ?User {
        return $this->oldUser;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}