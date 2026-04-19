<?php

namespace Modules\Course\app\Enums;

enum CourseStatusEnum: string
{

    case Draft = 'draft';
    case Published = 'published';
    case Archived = 'archived';
}
