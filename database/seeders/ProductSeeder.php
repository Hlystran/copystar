<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $categories = Category::all();

        // Создаем папку для продуктов если ее нет
        if (!Storage::disk('public')->exists('products')) {
            Storage::disk('public')->makeDirectory('products');
        }

        $products = [
            // Лазерные принтеры
            [
                'name' => 'Лазерный принтер HP LaserJet Pro M15w',
                'description' => 'Компактный монохромный лазерный принтер для домашнего использования и малого офиса. Идеально подходит для печати документов с высоким качеством.',
                'price' => 8990.00,
                'image' => 'products/printer.jpg',
                'country' => 'Китай',
                'year' => 2023,
                'model' => 'M15w',
                'category_id' => $categories->where('slug', 'laser-printers')->first()->id,
                'stock' => 15,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Canon i-SENSYS LBP213dw',
                'description' => 'Высокоскоростной лазерный принтер с двухсторонней печатью и Wi-Fi. Поддержка мобильной печати и облачных сервисов.',
                'price' => 12990.00,
                'image' => 'products/3dprinter.jpg',
                'country' => 'Япония',
                'year' => 2024,
                'model' => 'LBP213dw',
                'category_id' => $categories->where('slug', 'laser-printers')->first()->id,
                'stock' => 8,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Brother HL-L2340DWR',
                'description' => 'Надежный лазерный принтер с автоматической двусторонней печатью. Экономичный расход тонера и низкая стоимость печати.',
                'price' => 10990.00,
                'image' => 'products/3dprinter.jpg',
                'country' => 'Япония',
                'year' => 2023,
                'model' => 'HL-L2340DWR',
                'category_id' => $categories->where('slug', 'laser-printers')->first()->id,
                'stock' => 12,
                'created_at' => now(),
                'updated_at' => now()
            ],

            // Струйные принтеры
            [
                'name' => 'Струйный принтер Epson L805',
                'description' => 'Шестицветный струйный принтер с системой непрерывной подачи чернил. Отличное качество фото-печати.',
                'price' => 18990.00,
                'image' => 'products/printer.jpg',
                'country' => 'Япония',
                'year' => 2023,
                'model' => 'L805',
                'category_id' => $categories->where('slug', 'inkjet-printers')->first()->id,
                'stock' => 6,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Canon PIXMA G1420',
                'description' => 'МФУ с СНПЧ для экономичной печати в домашних условиях. Низкая стоимость отпечатка и простота обслуживания.',
                'price' => 15990.00,
                'image' => 'products/printer.jpg',
                'country' => 'Япония',
                'year' => 2024,
                'model' => 'G1420',
                'category_id' => $categories->where('slug', 'inkjet-printers')->first()->id,
                'stock' => 10,
                'created_at' => now(),
                'updated_at' => now()
            ],

            // Термопринтеры
            [
                'name' => 'Термопринтер Zebra ZD410',
                'description' => 'Промышленный термопринтер для печати этикеток и штрих-кодов. Высокая скорость и надежность.',
                'price' => 24990.00,
                'image' => 'products/3dprinter.jpg',
                'country' => 'США',
                'year' => 2024,
                'model' => 'ZD410',
                'category_id' => $categories->where('slug', 'thermal-printers')->first()->id,
                'stock' => 4,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ];

        foreach ($products as $product) {
            // Создаем товар
            $newProduct = Product::create([
                'name' => $product['name'],
                'description' => $product['description'],
                'price' => $product['price'],
                'image' => $product['image'],
                'country' => $product['country'],
                'year' => $product['year'],
                'model' => $product['model'],
                'category_id' => $product['category_id'],
                'stock' => $product['stock'],
                'created_at' => $product['created_at'],
                'updated_at' => $product['updated_at']
            ]);

            // Создаем placeholder изображение если файла нет
            $imagePath = storage_path('app/public/' . $product['image']);
            if (!file_exists($imagePath)) {
                $this->createPlaceholderImage($imagePath, $product['name']);
            }
        }
    }

    /**
     * Создает placeholder изображение для товара
     */
    private function createPlaceholderImage($path, $name)
    {
        // Создаем простое изображение с помощью GD
        $image = imagecreate(400, 300);

        // Фон - светло-бирюзовый
        $bgColor = imagecolorallocate($image, 204, 235, 230);
        imagefill($image, 0, 0, $bgColor);

        // Текст - темно-бирюзовый
        $textColor = imagecolorallocate($image, 13, 148, 136);

        // Добавляем текст с названием товара
        $text = wordwrap($name, 20, "\n");
        $lines = explode("\n", $text);

        $y = 120;
        foreach ($lines as $line) {
            imagettftext($image, 16, 0, 200, $y, $textColor, storage_path('app/arial.ttf'), $line);
            $y += 30;
        }

        // Сохраняем изображение
        imagejpeg($image, $path, 80);
        imagedestroy($image);
    }
}
