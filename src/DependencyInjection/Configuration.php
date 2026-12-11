<?php

namespace Ctissier\PhpSpreadsheetBundle\DependencyInjection;

use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

/**
 * Configures the class with standard options.
 *
 * @package Ctissier\PhpSpreadsheetBundle\DependencyInjection
 */
class Configuration implements ConfigurationInterface
{

    /**
     * @inheritdoc
     */
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $builder = new TreeBuilder('ctissier_phpoffice');

        return $builder;
    }

}
