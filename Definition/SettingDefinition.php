<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Definition;

use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Collection\Depends;
use Wtfzdotnet\Nucleus\Collection\Resolvers;
use Wtfzdotnet\Nucleus\Scope\Scope;
use Wtfzdotnet\Nucleus\Setting\Setting;

class SettingDefinition
{
    private string $identifier;
    private string $label;
    private ?string $comment;
    private ?string $help;
    private Setting $type;
    private Resolvers $resolvers;
    private Contexts $contexts;
    private Depends $depends;
    private Scope $scope;

    public function __construct(
        string $identifier,
        string $label,
        Setting $type,
        ?Resolvers $resolvers = null,
        ?Contexts $contexts = null,
        ?Depends $depends = null,
        ?Scope $scope = null
    ) {
        $this->identifier = $identifier;
        $this->label      = $label;
        $this->type       = $type;
        $this->resolvers  = $resolvers ?? new Resolvers();
        $this->contexts   = $contexts ?? new Contexts();
        $this->depends    = $depends ?? new Depends();
        $this->scope      = $scope;
    }

    public function getIdentifier(): string
    {
        return $this->identifier;
    }

    public function setIdentifier(string $identifier): SettingDefinition
    {
        $this->identifier = $identifier;

        return $this;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function setLabel(string $label): SettingDefinition
    {
        $this->label = $label;

        return $this;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function setComment(?string $comment): SettingDefinition
    {
        $this->comment = $comment;

        return $this;
    }

    public function getHelp(): ?string
    {
        return $this->help;
    }

    public function setHelp(?string $help): SettingDefinition
    {
        $this->help = $help;

        return $this;
    }

    public function getType(): Setting
    {
        return $this->type;
    }

    public function setType(Setting $type): SettingDefinition
    {
        $this->type = $type;

        return $this;
    }

    public function getResolvers(): Resolvers
    {
        return $this->resolvers;
    }

    public function setResolvers(Resolvers $resolvers): SettingDefinition
    {
        $this->resolvers = $resolvers;

        return $this;
    }

    public function getContexts(): Contexts
    {
        return $this->contexts;
    }

    public function setContexts(Contexts $contexts): SettingDefinition
    {
        $this->contexts = $contexts;

        return $this;
    }

    public function getScope(): ?Scope
    {
        return $this->scope;
    }

    public function setScope(Scope $scope): SettingDefinition
    {
        $this->scope = $scope;

        return $this;
    }

    public function getDepends(): Depends
    {
        return $this->depends;
    }

    public function setDepends(Depends $depends): SettingDefinition
    {
        $this->depends = $depends;

        return $this;
    }
}
