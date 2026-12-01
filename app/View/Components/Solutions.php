<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Modules\CMS\Entities\CmsSectionItem;

class Solutions extends Component
{
    /**
     * Primera persona de la sección de docentes: su foto se usa en el centro
     * de la sección de soluciones.
     */
    protected $featuredTeacher;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->featuredTeacher = CmsSectionItem::with('item.items')
            ->where('section_id', 5)
            ->orderBy('position', 'asc')
            ->first();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.solutions', [
            'featuredTeacher' => $this->featuredTeacher,
        ]);
    }
}
