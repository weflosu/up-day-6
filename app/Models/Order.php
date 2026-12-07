<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatus()
    {
        $status = [
            0 => 'Новая',
            1 => 'Мероприятие назначено',
            2 => 'Мероприятие завершено',
        ];
        return $status[$this->status] ?? 'Неизвестно';
    }
    public function getPlacement()
    {
        $placement = [
            1 => 'Аудитория',
            2 => 'Коворкинг',
            3 => 'Кинозал',
        ];
        return $placement[$this->placement] ?? 'Неизвестно';
    }
}
