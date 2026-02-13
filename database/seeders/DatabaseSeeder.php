<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Кыргызские преподаватели
        DB::table('teachers')->insert([
            ['name' => 'Айгуль Кадырова', 'language' => 'Кыргызский', 'bio' => 'Носитель, 12 лет опыта, Бишкек', 'photo' => 'https://randomuser.me/api/portraits/women/68.jpg', 'created_at' => now()],
            ['name' => 'Бекболот Асанов', 'language' => 'Кыргызский', 'bio' => 'Специалист по грамматике и литературе', 'photo' => 'https://randomuser.me/api/portraits/men/45.jpg', 'created_at' => now()],
            ['name' => 'Гүлназ Токторалиева', 'language' => 'Кыргызский', 'bio' => 'Разговорный кыргызский + подготовка к ОРТ', 'photo' => 'https://randomuser.me/api/portraits/women/32.jpg', 'created_at' => now()],
            ['name' => 'Руслан Жусупов', 'language' => 'Кыргызский', 'bio' => 'Детский преподаватель, игровой метод', 'photo' => 'https://randomuser.me/api/portraits/men/67.jpg', 'created_at' => now()],
            ['name' => 'Салтанат Эркинбекова', 'language' => 'Кыргызский', 'bio' => 'Подготовка к экзаменам (КРТ, IELTS)', 'photo' => 'https://randomuser.me/api/portraits/women/24.jpg', 'created_at' => now()],
            ['name' => 'Тимур Мамытов', 'language' => 'Кыргызский', 'bio' => 'Бизнес-кыргызский, работа с взрослыми', 'photo' => 'https://randomuser.me/api/portraits/men/12.jpg', 'created_at' => now()],
            ['name' => 'Нуржамал Осмонова', 'language' => 'Кыргызский', 'bio' => 'Носитель из Оша, диалекты', 'photo' => 'https://randomuser.me/api/portraits/women/79.jpg', 'created_at' => now()],
            ['name' => 'Эркин Токтогул уулу', 'language' => 'Кыргызский', 'bio' => 'Литература и поэзия', 'photo' => 'https://randomuser.me/api/portraits/men/89.jpg', 'created_at' => now()],
        ]);

        // Отзывы на трёх языках
        $review = 
        DB::table('reviews')->insert([
            ['student_name' => 'Айжан', 'text' => 'Мугалимдер абдан жакшы түшүндүрөт. Кыргыз тилин тез үйрөндүм!', 'language' => 'ky'],
            ['student_name' => 'John Smith', 'text' => 'Amazing Kyrgyz language course! Teachers are native and very patient.', 'language' => 'en'],
            ['student_name' => 'Мария Иванова', 'text' => 'Лучшая школа кыргызского в Бишкеке! Рекомендую всем!', 'language' => 'ru'],
            ['student_name' => 'Бекзат', 'text' => 'Сабактар кызыктуу, тапшырмалар пайдалуу. Рахмат чоң!', 'language' => 'ky'],
            ['student_name' => 'Emma Wilson', 'text' => 'I improved my Kyrgyz so fast thanks to Gulnaz!', 'language' => 'en'],
            ['student_name' => 'Ольга', 'text' => 'За 3 месяца сдала ОРТ по кыргызскому на 200+ баллов!', 'language' => 'ru'],
            ['student_name' => 'Алтынбек', 'text' => 'Мугалимдердин баары носитель, сабактар онлайн жана оффлайн.', 'language' => 'ky'],
            ['student_name' => 'David', 'text' => 'Best place to learn Kyrgyz in Bishkek!', 'language' => 'en'],
        ]);
    }
}