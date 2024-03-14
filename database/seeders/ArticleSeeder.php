<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    //I want to user faker in here
    public function run()
    {
        // Article::truncate();//clear all data from articles table before seeding new data
        
        $articles = [];
        for ($i=0; $i < 1000 ; $i++) {  
            # code...
            $article = [
                'name' => "Article Title " . rand(1,100),
                'description'=>$this->fakeDescription(),
                'user_id'=>rand(1,2),
                'category_id' => rand(2,3)
            ];
            
            array_push($articles,$article);
        }

       Article::insert($articles);
    }

    private function fakeDescription(){
        $descriptions = ["This is    a description of article number one.",
                          "Another Description",
                           "Lorem ipsum dolor sit amet consectetur adipisicing elit. Quasi quod voluptates eaque",
                           "A very long and detailed description that should not be cut off by anything"];
        return $descriptions[array_rand($descriptions)];
    }

    // public function run()
    // {
    //     Article::create([
    //         'name' =>"",
    //         'description'=> "This is a description for article" 
    //     ]);
    // }
}
