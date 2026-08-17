<?php

namespace App;

enum Mode: string
{
    case Production = 'prod';
    case Development = 'dev';
}
