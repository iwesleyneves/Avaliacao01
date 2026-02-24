<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Computeiros - N1</title>
</head>
<body>
    <?php
    class Carro{
        public $marca;
        public $modelo;
        public $ano;
        public $cor;
        public $velocidade = 0;
        function __construct($marca, $modelo, $ano, $cor, $velocidade){
            $this->marca = $marca;
            $this->modelo = $modelo;
            $this->ano = $ano;
            $this->cor = $cor;
            $this->velocidade = $velocidade;
        }

        public function acelerar(){
           $this->velocidade += 10;
           echo "O carro acelerou. Velocidade atual: " . $this->velocidade . " km/h<br>";
        }

        public function frear(){
            if($this->velocidade >= 10){
                $this->velocidade -= 10;
            }
            echo "O carro freou. Velocidade atual: " . $this->velocidade . " km/h<br>";
        }

    }

    $carro1 = new Carro(
        "Toyota", 
        "Corolla", 
        2020, "Prata", 
        0
        );
        
    $carro1->acelerar();
    $carro1->acelerar();
    
    $carro1->frear();
    $carro1->acelerar();
    


    ?>
</body>
</html>