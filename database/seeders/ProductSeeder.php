<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductType;
class ProductSeeder extends Seeder {
 public function run(): void {
  $rows = [
   ['Book', 'The Atlas of Quiet Places', 'Mara Vale', 14, 'replay/book-1.svg'],
   ['Book', 'A City Made of Glass', 'Iris North', 18, 'replay/book-2.svg'],
   ['Book', 'The Last Lighthouse', 'Elliot Reed', 12, 'replay/book-3.svg'],
   ['Book', 'Notes from Tomorrow', 'Nora Finch', 16, 'replay/book-4.svg'],
   ['Book', 'Wild Meridian', 'Avery Moss', 22, 'replay/book-5.svg'],
   ['Book', 'The Paper Observatory', 'Jules Hart', 19, 'replay/book-6.svg'],
   ['Book', 'After the Rain', 'Leah Stone', 11, 'replay/book-7.svg'],
   ['Book', 'The Midnight Library of Maps', 'Rowan Pike', 24, 'replay/book-8.svg'],
   ['Music', 'Afterhours', 'Velvet Relay', 24, 'replay/music-1.svg'],
   ['Music', 'Soft Signal', 'Milo Arc', 22, 'replay/music-2.svg'],
   ['Music', 'Orange Horizon', 'The Sundials', 28, 'replay/music-3.svg'],
   ['Music', 'Static Bloom', 'Echo District', 19, 'replay/music-4.svg'],
   ['Music', 'Night Transit', 'Lunar Avenue', 26, 'replay/music-5.svg'],
   ['Music', 'Blue Frequency', 'Nia Coast', 25, 'replay/music-6.svg'],
   ['Music', 'Parallel Lines', 'Mono Garden', 29, 'replay/music-7.svg'],
   ['Music', 'Daybreak Tapes', 'Sunday Circuit', 21, 'replay/music-8.svg'],
   ['Game', 'Neon Frontier', 'Northstar Studio', 45, 'replay/game-1.svg'],
   ['Game', 'Hollow Circuit', 'Pixel Foundry', 32, 'replay/game-2.svg'],
   ['Game', 'Driftline', 'Apex Lantern', 39, 'replay/game-3.svg'],
   ['Game', 'Skyward Colony', 'Cloud Harbor', 49, 'replay/game-4.svg'],
   ['Game', 'Ironwood', 'Moss Engine', 35, 'replay/game-5.svg'],
   ['Game', 'Orbit Runner', 'Arcade Atlas', 25, 'replay/game-6.svg'],
   ['Game', 'Lost Signal', 'Signal Works', 29, 'replay/game-7.svg'],
   ['Game', 'Ember Coast', 'Copper Fox', 42, 'replay/game-8.svg'],
  ];
  foreach ($rows as [$category,$title,$name,$price,$image]) {
   $type = ProductType::where('type',$category)->firstOrFail();
   Product::updateOrCreate(['title'=>$title,'name'=>$name],['price'=>$price,'image'=>$image,'product_type_id'=>$type->id]);
  }
 }
}
