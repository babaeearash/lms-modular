<?php

namespace Modules\Course\app\Enums;

enum SeasonStatusEnum: string
{

    case Draft = 'draft';
    case Published = 'published';
    case Archived = 'archived';
}
