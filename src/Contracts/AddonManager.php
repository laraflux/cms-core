<?php

namespace LaraFlux\CmsCore\Contracts;

interface AddonManager {
    public function enabled(): array;
    public function has(string $key): bool;
}