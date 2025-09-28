<?php

namespace DiscordEventsHandler\handlers\listeners;

enum ListenerPriority: int {
    case LOWEST = 0;
    case LOW = 50;
    case NORMAL = 100;
    case HIGH = 150;
    case HIGHEST = 200;
}