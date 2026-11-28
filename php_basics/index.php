<?php

$name = "Talha";
echo "Hi " . $name . "\n";
echo "Hi $name\n";

$skills = ["JavaScript","React","Node"];

$project =["title"=>"todo app","stars"=>10]; 

echo $project["title"] . "\n";


foreach ($skills as $skill) {
    echo $skill . "\n";
}

function greet($name){
    echo "hello ".$name;
}

class User{
    public function __construct(public $name){

    }
}

$user = new User("talha");
echo $user->name . "\n";

if($project["stars"] >=50){
    echo "Famous Project\n";
}elseif($project["stars"]>=10){
    echo "Popular Project\n";
}else{
    echo "new projec\n";
}


class  Project{
    public static function create($title){
        return "Created ".$title;
    }
}

echo Project::create("portfolio") . "\n";


function handle($path,$callback){
    echo $path . " --> " . $callback() . "\n"; 
}

handle("/",function(){
    return "home page";
});