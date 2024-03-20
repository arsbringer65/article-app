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
        for ($i = 0; $i < 10000; $i++) {
            # code...
            $article = [
                'name' => "Article Title " . rand(1, 100),
                'description' => $this->fakeDescription(),
                'user_id' => $this->user_id(),
                'category_id' => $this->category_id(),
            ];

            array_push($articles, $article);
        }

        Article::insert($articles);
    }

    private function user_id (){
        $user_id = [1, 2, 3, 4, 5];
        return $user_id[rand(0, count($user_id) -1)];
    }
    private function category_id (){
        $category_id = [3,6,7];
        return $category_id[rand(0, count($category_id) -1)];
    }
    private function fakeDescription()
    {
        $descriptions = [
            "This is    a description of article number one.", "A Description", "Some Desicription",
            "Another Description",
            "Lorem ipsum dolor sit amet consectetur adipisicing elit. Quasi quod voluptates eaque",
            "A very long and detailed description that should not be cut off by anything"
        ];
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
