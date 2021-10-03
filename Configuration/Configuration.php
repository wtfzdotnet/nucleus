<?php

declare(strict_types=1);

namespace Wtfzdotnet\Nucleus\Configuration;

use Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition;
use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;
use Wtfzdotnet\Nucleus\Setting\DefaultSetting;

class Configuration implements ConfigurationInterface
{
    public function getConfigTreeBuilder()
    {
        $treeBuilder = new TreeBuilder('config');
        $rootNode    = $treeBuilder->getRootNode();

        $rootNode
            ->children()
            ->append($this->getSettingsNode())
            ->append($this->getFeatureFlagsNode())
            ->end();

        return $treeBuilder;
    }

    private function getSettingsNode(): ArrayNodeDefinition
    {
        $treeBuilder = new TreeBuilder('settings');
        $node        = $treeBuilder->getRootNode();

        $registryNode = $node
            ->info('Contains the settings to be managed.')
            ->arrayPrototype();

        $registryNode
            ->children()
                ->scalarNode('type')
                    ->info('The setting\'s class')
                    ->defaultValue(DefaultSetting::class)
                    ->isRequired()
                ->end()
                ->scalarNode('identifier')
                    ->info('The setting\'s identifier')
                    ->isRequired()
                ->end()
            ->end();

        return $node;
    }

    private function getFeatureFlagsNode(): ArrayNodeDefinition
    {
        $treeBuilder = new TreeBuilder('feature_flags');
        $node        = $treeBuilder->getRootNode();

        $registryNode = $node
            ->info('Contains the feature flags to be managed.')
            ->arrayPrototype();

        $registryNode
            ->children()
                ->scalarNode('type')
                    ->info('The feature flag\'s class')
                    ->defaultValue(DefaultSetting::class)
                    ->isRequired()
                ->end()
                ->scalarNode('identifier')
                    ->info('The setting\'s identifier')
                    ->isRequired()
                ->end()
            ->end();

        return $node;
    }

    private function getDependsNode(): ArrayNodeDefinition
    {
        $treeBuilder = new TreeBuilder('depends');
        $node        = $treeBuilder->getRootNode();

        $dependsNode = $node
            ->info('Contains the dependencies of this node, used for both settings and feature flags.')
            ->arrayPrototype();

        $dependsNode
            ->children()
                ->scalarNode('type')
                ->info('The feature flag\'s class')
                ->defaultValue(DefaultSetting::class)
                ->isRequired()
            ->end()
            ->scalarNode('identifier')
                ->info('The setting\'s identifier')
                ->isRequired()
                ->end()
            ->end();

        return $node;
    }
}
