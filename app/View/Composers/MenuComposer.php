<?php

namespace App\View\Composers;

use App\Models\Menu;
use Illuminate\View\View;

class MenuComposer
{
    public function compose(View $view): void
    {
        $menus = Menu::with([
            'children' => function ($query) {
                $query->where('status', true)
                    ->orderBy('sort');
            }
        ])
            ->whereNull('parent_id')
            ->where('status', true)
            ->orderBy('sort')
            ->get();

        $view->with('menus', $menus);
    }
}