<?php

namespace DiscordEventsHandler\handlers;

abstract class Event {
    public function isCancellable(): bool {
        return false;
    }
}