<?php

namespace App\Services;

use RuntimeException;

/** Last.fm answered, but with an error (unknown artist, bad username and so on). */
class LastfmError extends RuntimeException
{
}
