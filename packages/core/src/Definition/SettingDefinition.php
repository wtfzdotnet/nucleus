<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Definition;

use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Collection\Depends;
use Wtfzdotnet\Nucleus\Collection\Resolvers;
use Wtfzdotnet\Nucleus\Collection\Validators;
use Wtfzdotnet\Nucleus\Provider\Writer;
use Wtfzdotnet\Nucleus\Scope\Scope;
use Wtfzdotnet\Nucleus\Setting\Setting;
use Wtfzdotnet\Nucleus\Validation\ValidatorInterface;

class SettingDefinition
{
    private string $identifier;
    private string $label;
    private ?string $comment = null;
    private ?string $help = null;
    private Setting $type;
    private Resolvers $resolvers;
    private Contexts $contexts;
    private Depends $depends;
    private ?Scope $scope = null;
    private ?Writer $writer = null;
    private bool $sensitive = false;
    private Validators $validators;

    public function __construct(
        string $identifier,
        string $label,
        Setting $type,
        ?Resolvers $resolvers = null,
        ?Contexts $contexts = null,
        ?Depends $depends = null,
        ?Scope $scope = null,
        ?Validators $validators = null
    ) {
        $this->identifier = $identifier;
        $this->label = $label;
        $this->type = $type;
        $this->resolvers = $resolvers ?? new Resolvers();
        $this->contexts = $contexts ?? new Contexts();
        $this->depends = $depends ?? new Depends();
        $this->scope = $scope;
        $this->validators = $validators ?? new Validators();
    }

    public function getIdentifier(): string
    {
        return $this->identifier;
    }

    public function setIdentifier(string $identifier): self
    {
        $this->identifier = $identifier;

        return $this;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function setLabel(string $label): self
    {
        $this->label = $label;

        return $this;
    }

    public function getComment(): ?string
    {
        return $this->comment;
    }

    public function setComment(?string $comment): self
    {
        $this->comment = $comment;

        return $this;
    }

    public function getHelp(): ?string
    {
        return $this->help;
    }

    public function setHelp(?string $help): self
    {
        $this->help = $help;

        return $this;
    }

    public function getType(): Setting
    {
        return $this->type;
    }

    public function setType(Setting $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function getResolvers(): Resolvers
    {
        return $this->resolvers;
    }

    public function setResolvers(Resolvers $resolvers): self
    {
        $this->resolvers = $resolvers;

        return $this;
    }

    public function getContexts(): Contexts
    {
        return $this->contexts;
    }

    public function setContexts(Contexts $contexts): self
    {
        $this->contexts = $contexts;

        return $this;
    }

    public function getScope(): ?Scope
    {
        return $this->scope;
    }

    public function setScope(Scope $scope): self
    {
        $this->scope = $scope;

        return $this;
    }

    public function getDepends(): Depends
    {
        return $this->depends;
    }

    public function setDepends(Depends $depends): self
    {
        $this->depends = $depends;

        return $this;
    }

    public function getWriter(): ?Writer
    {
        return $this->writer;
    }

    public function setWriter(?Writer $writer): self
    {
        $this->writer = $writer;

        return $this;
    }

    public function isSensitive(): bool
    {
        return $this->sensitive;
    }

    public function setSensitive(bool $sensitive): self
    {
        $this->sensitive = $sensitive;

        return $this;
    }

    public function getValidators(): Validators
    {
        return $this->validators;
    }

    public function setValidators(Validators $validators): self
    {
        $this->validators = $validators;

        return $this;
    }

    public function addValidator(ValidatorInterface $validator): self
    {
        $this->validators->add($validator);

        return $this;
    }
}
