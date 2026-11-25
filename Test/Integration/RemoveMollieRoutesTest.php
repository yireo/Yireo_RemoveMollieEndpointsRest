<?php

declare(strict_types=1);

namespace Yireo\RemoveMollieEndpointsRest\Test\Integration;

use Magento\Framework\Interception\DefinitionInterface;
use Magento\Framework\Interception\PluginListInterface;
use Magento\TestFramework\Helper\Bootstrap;
use Magento\Webapi\Model\Config\Converter;
use Magento\Webapi\Model\Config\Reader;
use PHPUnit\Framework\TestCase;
use Yireo\RemoveMollieEndpointsRest\Plugin\RemoveMollieRoutes;

class RemoveMollieRoutesTest extends TestCase
{
    public function testPluginIsRegistered(): void
    {
        $pluginCode = 'Yireo_RemoveMollieEndpointsRest::removeMollieRoutes';
        $pluginList = Bootstrap::getObjectManager()->get(PluginListInterface::class);
        $next = $pluginList->getNext(Reader::class, 'read');

        $this->assertContains($pluginCode, $next[DefinitionInterface::LISTENER_AFTER] ?? []);
        $this->assertInstanceOf(RemoveMollieRoutes::class, $pluginList->getPlugin(Reader::class, $pluginCode));
    }

    public function testWebapiConfigContainsNoMollieRoutes(): void
    {
        $config = Bootstrap::getObjectManager()->create(Reader::class)->read();

        $this->assertArrayHasKey('/V1/products', $config[Converter::KEY_ROUTES]);
        foreach ($config[Converter::KEY_ROUTES] as $url => $routes) {
            $this->assertDoesNotMatchRegularExpression('#/mollie(/|$)#i', (string)$url);
            foreach ($routes as $route) {
                $this->assertStringStartsNotWith(
                    'Mollie\\',
                    ltrim((string)$route[Converter::KEY_SERVICE][Converter::KEY_SERVICE_CLASS], '\\')
                );
            }
        }

        foreach (array_keys($config[Converter::KEY_SERVICES]) as $serviceClass) {
            $this->assertStringStartsNotWith('Mollie\\', ltrim((string)$serviceClass, '\\'));
        }
    }
}
