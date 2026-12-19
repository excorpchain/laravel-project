<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $stages = [
            ['Создать виртуальную машину Laravel-VPS', true],
            ['Установить Ubuntu Server 24.04 LTS', true],
            ['Настроить NAT и SSH (порт 2222)', true],
            ['Установить Nginx, PHP 8.3, MySQL, Composer', true],
            ['Развернуть проект и выполнить миграции', true],
            ['Обновить проект через Git', false],
        ];

        foreach ($stages as [$title, $done]) {
            Task::firstOrCreate(['title' => $title], ['is_done' => $done]);
        }
    }
}
