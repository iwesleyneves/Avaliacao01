<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Computeiros - N1</title>
</head>
<body>
    <?php
    //classe Carro
    class Carro{
        public $marca;
        public $modelo;
        public $ano;
        public $cor;
        public $velocidade = 0;

        //construtor para inicializar os atributos do carro
        function __construct($marca, $modelo, $ano, $cor, $velocidade){
            //inicializando os atributos do carro
            $this->marca = $marca;
            $this->modelo = $modelo;
            $this->ano = $ano;
            $this->cor = $cor;
            $this->velocidade = $velocidade;
        }

        //método para acelerar o carro
        public function acelerar(){
            //aumenta a velocidade do carro em 10 km/h
           $this->velocidade += 10;
           echo "O carro acelerou. Velocidade atual: " . $this->velocidade . " km/h<br>";
        }

        //método para frear o carro
        public function frear(){
            //diminui a velocidade do carro em 10 km/h, mas não pode ser menor que 0
            if($this->velocidade >= 10){
                //diminui a velocidade do carro em 10 km/h
                $this->velocidade -= 10;
            }
            echo "O carro freou. Velocidade atual: " . $this->velocidade . " km/h<br>";
        }

        public function caracteristica(){
            echo "Marca: " . $this->marca . "<br>";
            echo "Modelo: " . $this->modelo . "<br>";
            echo "Ano: " . $this->ano . "<br>";
            echo "Cor: " . $this->cor . "<br>";
        }

    }

    //criando um objeto da classe Carro
    $carro1 = new Carro(
        "Volkswagen", 
        "Fusca", 
        2005, 
        "Azul", 
        0
        );
        
    //puxando os métodos para acelerar e frear o carro

    $carro1->caracteristica();
    $carro1->acelerar();
    $carro1->acelerar();
    
    $carro1->frear();
    $carro1->acelerar();
    


    ?>
</body>
</html>