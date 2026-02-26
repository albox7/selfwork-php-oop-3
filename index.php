<?php

class Vertebrates {

	public function __construct() {
		$this->Tipologia();
	}

	protected function Tipologia() {
		echo "Sono un animale Vertebrato\n";
	}
}

class ColdBlooded extends Vertebrates {

	protected function Tipologia() {
		parent::Tipologia();
		echo "Sono un animale a Sangue Freddo\n";
	}
}

class Fish extends ColdBlooded {

	protected function Tipologia() {
		parent::Tipologia();
		echo "Splash!\n";
	}
}

class Reptiles extends ColdBlooded {

	protected function Tipologia() {
		parent::Tipologia();
		echo "Sono un SERPENTE!\n";
	}
}

class Amphibians extends ColdBlooded {

	protected function Tipologia() {
		parent::Tipologia();
		echo "Sono un RANOCCHIO!\n";
	}
}


class WarmBlooded extends Vertebrates {

	protected function Tipologia() {
		parent::Tipologia();
		echo "Sono un animale a Sangue Caldo\n";
	}
}

class Mammals extends WarmBlooded {

	protected function Tipologia() {
		parent::Tipologia();
		echo "Sono un LEONE!\n";
	}
}

class Bird extends WarmBlooded {
	
	protected function Tipologia() {
		parent::Tipologia();
		echo "Sono una PERNICE!\n";
	}
}



echo "\n";
$trota = new Fish();
echo "\n";

$cobra = new Reptiles();
echo "\n";

$rana = new Amphibians();
echo "\n";

$leone = new Mammals();
echo "\n";

$pernice = new Bird();
echo "\n";
