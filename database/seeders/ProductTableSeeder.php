<?php

namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;


use function Symfony\Component\Clock\now;

class ProductTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

     $fake = Faker::create();
        $categoryIds = DB::table('category')->pluck('id')->toArray();

        if(empty($categoryIds)){
            $this->command->warn('No hay categoria en la table category');
            return;
        }
        $products = [];

        for($i = 1; $i<=50; $i++){
            $products[] = [
                'name'=> $fake->word,
                'description'=> $fake->sentence,
                'price'=> fake()->randomFloat(2,10,500),
                'category_id' => $fake->randomElement($categoryIds),
                'created_at'=> now(),
                'updated_at'=> now(),
            ];

            DB::table('product')->insert($products);
        }
    }
}
