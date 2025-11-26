<?php

namespace LaraFlux\CmsCore\Support;

use LaraFlux\CmsCore\Contracts\AddonManager;

class NullAddonManager implements AddonManager {
    public function enabled(): array { return []; }
    
    public function has(string $key): bool { return false; }
}