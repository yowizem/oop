<?php 
class Ingredients{
    public $ingredient_name = "";
    public $quantity = "";
    private $amount = "";
    public $all_ingredients = array();

    public function set_ingredient($ingredient_name, $quantity, $price){
        $this->ingredient_name = $ingredient_name;
        $this->quantity = $quantity;
        $this->amount = $price * $quantity;

        array_push($this->all_ingredients, array(
            $this->ingredient_name,
            $this->quantity,
            $this->amount,
        ));

        
        
    }

    public function get_ingredients()
    {
        echo "The ingredients was: ";
        foreach ($this->all_ingredients as $key => $value) {
            echo "<br>";
            echo $value[1] ." piece of ". $value[0] . " - " . $value[2] . " pesos";
        }
    }
}

class Recipe extends Ingredients{
    private $recipe = array();
    public $recipe_name = "";

    public function set_recipe($step, $method, $ingredient){
        array_push($this->recipe, array(
            'step' => $step,
            'method' => $method,
            'ingredient' => $ingredient
        ));
    }

    public function get_recipe(){
        echo "<br>";
        echo "Cooking Method: <br>";
        foreach ($this->recipe as $key => $value) {
            echo 'Step '. $value['step'] . ": ". $value['method'] . " " . $this->all_ingredients[$value['ingredient'] - 1][0] . "<br>";
        }

        $total_cost = 0;
        foreach ($this->all_ingredients as $key => $value) {
            $total_cost += $value[2];
        }
        echo "You cook the ".$this->recipe_name." : Total Cost - " . $total_cost ." PESOS";
    }
}



$adobo = new Recipe();
$adobo->set_ingredient('Mantika', 3, 25);
$adobo->set_ingredient('Toyo', 1, 25);
$adobo->set_ingredient('Garlic', 1, 15);
$adobo->set_ingredient('Suka', 1, 25);
$adobo->set_ingredient('Manok', 3, 100);
$adobo->set_ingredient('Paminta', 2, 10);
$adobo->get_ingredients();

$adobo->recipe_name = "Adobong Manok";
$adobo->set_recipe(1,'Saute the ', 3);
$adobo->set_recipe(2,'using ', 1);
$adobo->set_recipe(3,'Add 1/2 cup of water and add the ', 2);
$adobo->set_recipe(4,'Put all the ', 5);
$adobo->set_recipe(5,'Put the ', 6);
$adobo->set_recipe(6,'Wait 10 mins and add the ', 2);
$adobo->get_recipe();

echo '<br>-------------------<br>';

$itlog = new Recipe();
$itlog->recipe_name = "Nilagang Egglog";
$itlog->set_ingredient('Large Egg', 3, 25);
$itlog->set_ingredient('Distilled Water', 2, 25);
$itlog->get_ingredients();

$itlog->set_recipe(1,'Heat the ', 2);
$itlog->set_recipe(2,'Drop the ', 1);
$itlog->get_recipe();

echo '<br>-------------------<br>';

$canton = new Recipe();
$canton->recipe_name = "Nilagang Pancit Canton";
$canton->set_ingredient('Pancit Canton', 3, 12);
$canton->set_ingredient('Distilled Water', 2, 25);
$canton->get_ingredients();

$canton->set_recipe(1,'Heat the ', 2);
$canton->set_recipe(2,'Drop the ', 1);
$canton->get_recipe();

//Interface = implements
abstract class ShopBluePrint{
    //compute interest - 10% of total_cost
    abstract public function compute_interest();
    
    //get_recipe - get all recipe
    abstract public function get_recipe();
}

class Shop extends ShopBluePrint{
    //Shop name
    //set_shop_recipe
    public $shop_name = "My Shop";
    public $all_shop_recipe;

    public function compute_interest()
    {
        $recipes = $this->all_shop_recipe;
        
        $shop_recipe = array();
        foreach ($recipes as $r_key => $r_value) {
            $total_amount = 0;
            foreach ($r_value->all_ingredients as $key => $value) {
                // echo $value[2];
                $total_amount += $value[2];
            }

            array_push($shop_recipe, array(
                $r_value->recipe_name,
                $total_amount += $total_amount * .1
            ));
        }

        $this->all_shop_recipe = $shop_recipe;
    }

    public function get_recipe($recipes = array())
    {   
        $this->all_shop_recipe = $recipes;
        $this->compute_interest();
    }

    public function set_shop_recipe(){
        echo "Welcome to ". $this->shop_name. "<br> Foods are: <br>";
        foreach ($this->all_shop_recipe as $key => $value) {
            echo "💸 ".$value[0] . " - P". $value[1].'<br>';
        }
    }
}

echo "<br><br><br>";

$shop1 = new Shop();
$shop1->get_recipe(array($adobo,$canton, $itlog));
$shop1->shop_name = "Mang Jose Tapsilugan atbp";
$shop1->set_shop_recipe();

?>
