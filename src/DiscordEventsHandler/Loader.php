<?php

namespace DiscordEventsHandler;

// Autoload dependencies
echo __DIR__ . "/../../vendor/autoload.php";
require_once realpath(__DIR__ . "/../../vendor/autoload.php");

use Discord\Discord;
use Discord\Exceptions\IntentException;
use Discord\WebSockets\Intents;
use ByJG\DesignPattern\Singleton;
use DiscordEventsHandler\handlers\EventsHandler;
use Dotenv\Dotenv;

/**
 * This class is responsible for initializing the DiscordPHP client,
 * setting up event handlers, and running the bot.
 *
 * It uses the Singleton pattern to ensure only one instance of
 * the Discord client exists throughout the application lifecycle.
 */
final class Loader {
    use Singleton;

    /**
     * @var Discord The DiscordPHP client instance.
     */
    private Discord $discord;

    /**
     * Initializes the environment variables, creates the Discord client
     * with all intents enabled and sets up the
     * event handlers.
     *
     * @throws IntentException If an invalid intent is used.
     */
    public function __construct() {
        // Load environment variables from .env file
        $dotenv = Dotenv::createImmutable(__DIR__ . "/../..");
        $dotenv->load();

        // Initialize the Discord client
        $this->discord = new Discord([
            "token" => $_ENV["DISCORD_TOKEN"],
            "intents" => Intents::getAllIntents()
        ]);

        // Set up event handlers
        EventsHandler::getInstance()->setup($this->discord);
    }

    /**
     * Get the Discord client instance.
     *
     * @return Discord The DiscordPHP client.
     */
    public function getDiscord(): Discord {
        return $this->discord;
    }

    /**
     * Starts the internal event loop of DiscordPHP.
     *
     * This method blocks the execution until the bot is stopped.
     *
     * @return void
     * @internal
     */
    public function run(): void {
        $this->discord->run();
    }
}

// Initialize and run the bot
$loader = Loader::getInstance();
$loader->run();
