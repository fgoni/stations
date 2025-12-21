<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Image extends Component
{
    public string $url;
    public ?string $title;
    public ?string $description;
    public ?int $width;
    public ?int $height;

    public function __construct(string $url, ?string $title = null, ?string $description = null, ?int $width = null, ?int $height = null)
    {
        $this->url = $url;
        $this->title = $title;
        $this->description = $description;
        $this->width = $width;
        $this->height = $height;
    }

    public function render()
    {
        return view('components.image');
    }
}
