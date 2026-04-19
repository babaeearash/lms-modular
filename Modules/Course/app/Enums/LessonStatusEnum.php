<?php

namespace Modules\Course\app\Enums;

enum LessonStatusEnum: string
{

    case Draft = 'پیش‌نویس';
    case Published = 'منتشر شده';
    case Archived = 'آرشیو شده';

    public function next()
    {
        return match($this) {
            self::Draft     => self::Published,
            self::Published => self::Archived,
            self::Archived  => self::Draft,
        };
    }
}
