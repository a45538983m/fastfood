<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['name'=>'Бургер Классический', 'price'=>25.00, 'description'=>'Сочный биф сыр соус', 'image'=>'images/burger.jpg'],
            ['name'=>'чизбургер', 'price'=>22.00, 'description'=>'Говядина и сыр Чеддлер','image'=>'images/cheesburger.jpg'],
            ['name'=>'Хот-дог', 'price'=>18.5, 'description'=>'Классический с горчицей','image'=>'images/hot-dog.jpg'],
            ['name'=>'Пицца Маргарита', 'price'=>48.00, 'description'=>'Томат, моцарелла, базилик','image'=>'images/pizza.jpg'],
            ['name'=>'Картофель фри', 'price'=>12.00, 'description'=>'Хрустящий, золотистый,','image'=>'images/free.jpg'],
            ['name'=>'Кока-кола 0.5','price'=>9.00, 'description'=>'Озлажденный напиток','image'=>'images/coca05.jpg'],
        ];
        foreach ($items as $i){
            Product::create($i);
        }
    }
}
