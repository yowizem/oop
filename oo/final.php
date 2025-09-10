<?php

class ingredient
{
    public $ingredients = [];
    public $quantities = [];
    public $prices = [];

    public function storing($ingre, $quan, $price)
    {
        array_push($this->ingredients, $ingre);
        array_push($this->quantities, $quan);
        array_push($this->prices, $price);

        echo "{$ingre} is successfulty been added. Quantity: {$quan} Price: Php {$price}" . "<br>";

    }

    public function calculate_price()
    {
        $total = 0;
        foreach ($this->prices as $price) {
            $total += $price;
        }
        return "The total price is: {$total}" . "<br>";
    }

    
      
}

class recipe extends ingredient
{
    private $recipe;

    public function cook($re) {
        $this->recipe = $re;
        echo "Wait for the {$this->ingredients[0]} to boil and put the {$this->ingredients[1]} and wait for 6mins." . "<br>";
        echo "You cooked: {$re}";
    } 


}

    $nilagang_itlog = new recipe();



    $nilagang_itlog->storing("Purified Water", 1, 40);
    $nilagang_itlog->storing("Egg", 3, 30);

    echo $nilagang_itlog->calculate_price();

    echo $nilagang_itlog->cook("Nilagang Itlog");

    echo "<br>";

    $sige = new recipe();

    

    $sige->storing("Purified Water pamghalaea", 1, 430);
    $sige->storing("Egg", 3, 303);

    echo $sige->calculate_price();

    echo $sige->cook("Nilagang Itlog");

    echo "<br>";


    // print_r($nilagang_itlog);






