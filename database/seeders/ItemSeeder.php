<?php

namespace Database\Seeders;
use App\Models\Item;
use Illuminate\Database\Seeder;
class ItemSeeder extends Seeder
{public function run():void
    {
        Item::create(['name'=>'Notebook', 'price' =>3.5,'stock' => 20]);
     Item::create(['name'=>'Pen', 'price'=> 1.0,'stock'=> 40]);
        Item::create(['name' =>'Pencil','price' =>0.5, 'stock'=> 30]);
        Item::create(['name'=>'Bag', 'price'=> 12.0,'stock'=>10]);    Item::create(['name' => 'Ruler', 'price' => 0.75, 'stock' => 15]);
    }}

