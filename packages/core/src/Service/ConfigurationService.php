<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Service;

use Doctrine\Common\Collections\Expr\ClosureExpressionVisitor;
use LogicException;

use function sprintf;

use Wtfzdotnet\Nucleus\Collection\Contexts;
use Wtfzdotnet\Nucleus\Collection\Options;
use Wtfzdotnet\Nucleus\Exception\Service\SettingNotRegistered;
use Wtfzdotnet\Nucleus\Exception\Service\SettingNotWritable;
use Wtfzdotnet\Nucleus\Model\ResolvedSetting;
use Wtfzdotnet\Nucleus\Registry\SettingRegistry;
use Wtfzdotnet\Nucleus\Scope\Scope;
use Wtfzdotnet\Nucleus\Setting\SelectSetting;

class ConfigurationService
{
    private SettingRegistry $registry;

    public function __construct(SettingRegistry $registry)
    {
        $this->registry = $registry;
    }

    /**
     * Looks up the SettingDefinition for $identifier and iterates its Resolvers in order,
     * returning a ResolvedSetting for the first one that resolves. Returns null only if
     * the identifier isn't registered at all - if every resolver abstains, a ResolvedSetting
     * with wasResolved() === false is returned instead, still carrying the attempted trail.
     */
    public function get(string $identifier, ?Contexts $contexts = null): ?ResolvedSetting
    {
        $definition = $this->registry->get($identifier);

        if ($definition === null) {
            return null;
        }

        $attempted = [];

        foreach ($definition->getResolvers() as $resolver) {
            $resolution = $resolver->resolve($identifier, $contexts);

            if (!$resolution->isResolved()) {
                $attempted[] = $resolver;

                continue;
            }

            return new ResolvedSetting(
                $resolution->getValue(),
                $resolver,
                $attempted,
                $resolution->getMatchedScope(),
                $resolution->getMatchedRule(),
                $resolution->getInherited(),
                $definition->isSensitive(),
            );
        }

        return new ResolvedSetting(null, null, $attempted, null, null, [], $definition->isSensitive());
    }

    /**
     * Writes through the definition's configured Writer.
     *
     * @param mixed $value
     */
    public function set(string $identifier, $value, Scope $scope): void
    {
        $definition = $this->registry->get($identifier);

        if ($definition === null) {
            throw SettingNotRegistered::forIdentifier($identifier);
        }

        $writer = $definition->getWriter();

        if ($writer === null) {
            throw SettingNotWritable::forIdentifier($identifier);
        }

        $writer->save([
            'scope' => $scope->getIdentifier(),
            'setting' => $identifier,
            'value' => $value,
        ]);
    }

    /**
     * Reaches through SettingDefinition::getType() -> SelectSetting::getOptionProvider() -> Options.
     * Throws if the setting's type isn't select-backed.
     */
    public function getOptionsFor(string $identifier, ?Contexts $contexts = null): Options
    {
        $definition = $this->registry->get($identifier);

        if ($definition === null) {
            throw SettingNotRegistered::forIdentifier($identifier);
        }

        $type = $definition->getType();

        if (!$type instanceof SelectSetting) {
            throw new LogicException(sprintf('Setting <%s> is not select-backed and has no options.', $identifier));
        }

        return $type->getOptionProvider()->getOptions($contexts);
    }

    /**
     * Evaluates $identifier's declarative Depends metadata against the current resolved
     * values of the settings they reference. Purely a read/query helper for a form-rendering
     * layer to decide show/hide/required - does not alter get()'s own resolution of
     * $identifier, and does not touch set(). An empty Depends is trivially satisfied.
     */
    public function isSatisfied(string $identifier, ?Contexts $contexts = null): bool
    {
        $definition = $this->registry->get($identifier);

        if ($definition === null) {
            throw SettingNotRegistered::forIdentifier($identifier);
        }

        $visitor = new ClosureExpressionVisitor();

        foreach ($definition->getDepends() as $dependency) {
            $resolved = $this->get($dependency->getSettingIdentifier(), $contexts);
            $value = $resolved !== null ? $resolved->getValue() : null;

            $matcher = $visitor->dispatch($dependency->getCondition());

            if (!$matcher(['value' => $value])) {
                return false;
            }
        }

        return true;
    }
}
