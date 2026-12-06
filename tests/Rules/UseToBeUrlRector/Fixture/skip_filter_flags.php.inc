<?php

/**
 * @var string $url
 */
expect(filter_var($url, FILTER_VALIDATE_URL, FILTER_FLAG_PATH_REQUIRED))->not->toBeFalse();
