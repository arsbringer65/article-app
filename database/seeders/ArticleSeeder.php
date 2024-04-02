<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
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
        $articles = [];
        $user_id = collect(User::all()->modelKeys());
        $category_id = collect(Category::all()->modelKeys());


        for ($i = 0; $i < 50000; $i++) {
            # code...
            $articles[] = [
                'name' => "Article Title " . rand(1, 100),
                'description' => $this->fakeDescription(),
                'user_id' => $user_id->random(),
                'category_id' => $category_id->random()
            ];

            // array_push($articles, $article);
        }

        $chunks = array_chunk($articles, 5000);
        foreach($chunks as $chunk){
            Article::insert($chunk);
        }
        // Article::insert($articles);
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
