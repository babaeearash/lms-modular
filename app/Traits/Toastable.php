<?php

namespace App\Traits;

trait Toastable
{
    public function toast($color, $title)
    {
        $this->dispatch('toast', color: $color, title: $title);
    }

    public function toastSuccess($title)
    {
        $this->toast('success', $title);
    }

    public function toastError($title)
    {
        $this->toast('danger', $title);
    }

    public function toastWarning($title)
    {
        $this->toast('warning', $title);
    }

    public function toastInfo($title)
    {
        $this->toast('info', $title);
    }

    public function toastPrimary($title)
    {
        $this->toast('primary', $title);
    }

    public function toastSecondary($title)
    {
        $this->toast('secondary', $title);
    }
}
