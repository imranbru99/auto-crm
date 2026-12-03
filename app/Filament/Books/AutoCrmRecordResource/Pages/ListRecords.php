<?php

namespace App\Filament\Books\AutoCrmRecordResource\Pages;

use App\Filament\Books\AutoCrmRecordResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = AutoCrmRecordResource::class;
}
