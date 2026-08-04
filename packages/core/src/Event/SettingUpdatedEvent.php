<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Event;

final class SettingUpdatedEvent
{
    private string $scope;
    private string $setting;

    /** @var mixed */
    private $value;

    /**
     * @param mixed $value
     */
    public function __construct(string $scope, string $setting, $value)
    {
        $this->scope = $scope;
        $this->setting = $setting;
        $this->value = $value;
    }

    public function getScope(): string
    {
        return $this->scope;
    }

    public function getSetting(): string
    {
        return $this->setting;
    }

    /** @return mixed */
    public function getValue()
    {
        return $this->value;
    }
}
