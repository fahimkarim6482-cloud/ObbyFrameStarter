<?php

declare(strict_types=1);

namespace ObbyFrame\Starter;

use pocketmine\command\Command;
use pocketmine\command\CommandSender;
use pocketmine\plugin\PluginBase;

final class Main extends PluginBase{
	protected function onEnable() : void{
		$this->getLogger()->info("ObbyFrameStarter is ready.");
	}

	public function onCommand(CommandSender $sender, Command $command, string $label, array $args) : bool{
		if($command->getName() !== "hello"){
			return false;
		}

		$sender->sendMessage("Hello, " . $sender->getName() . "! Welcome to the server.");
		return true;
	}
}
