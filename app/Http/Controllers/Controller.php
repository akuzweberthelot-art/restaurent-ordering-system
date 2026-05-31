<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function respondWithAlert(string $type, string $message)
    {
        return redirect()->back()->with('alert', ['type' => $type, 'message' => $message]);
    }
}
