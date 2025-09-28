<?php

namespace DiscordEventsHandler\events\guilds\members;

use Discord\Parts\User\Member;
use DiscordEventsHandler\events\traits\CancellableTrait;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with two Member objects when a member is updated in a guild.
 *
 * Note that the old member may be null if loadAllMembers is disabled.
 */
class GuildMemberUpdateEvent extends Event {
    use CancellableTrait;

    public function __construct(
        private Member $newMember,
        private ?Member $oldMember
    ) {}

    /**
     * @return Member
     */
    public function getNewMember(): Member {
        return $this->newMember;
    }

    /**
     * @return Member|null
     */
    public function getOldMember(): ?Member {
        return $this->oldMember;
    }

    public function cancelEventInternal(): void {
        // TODO: Implement cancelEventInternal() method.
    }
}