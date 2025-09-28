<?php

namespace DiscordEventsHandler\events;

use Discord\Parts\Interactions\Interaction;
use DiscordEventsHandler\handlers\Event;

/**
 * Called with an Interaction object when an interaction is created.
 *
 * Application Command & Message component listeners are processed before this event is called.
 *
 * Useful if you want to create a customized callback or have interaction response persists after Bot restart.
 */
class InteractionCreateEvent extends Event {
    public function __construct(
        private Interaction $interaction
    ) {}

    public function getInteraction(): Interaction {
        return $this->interaction;
    }
}