<?php

namespace App;

/** Extra service layer (build variant 5). */
class SurveyService
{
    public function normalize(string $name): string
    {
        return trim($name);
    }
}
