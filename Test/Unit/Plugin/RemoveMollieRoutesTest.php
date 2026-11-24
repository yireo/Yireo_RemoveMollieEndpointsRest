<?php

declare(strict_types=1);

namespace Yireo\RemoveMollieEndpointsRest\Test\Unit\Plugin;

use Magento\Webapi\Model\Config\Reader;
use PHPUnit\Framework\TestCase;
use Yireo\RemoveMollieEndpointsRest\Plugin\RemoveMollieRoutes;

class RemoveMollieRoutesTest extends TestCase
{
    public function testAfterRead(): void
    {
        $config = [
            'services' => [
                'Magento\\Catalog\\Api\\ProductRepositoryInterface' => ['V1' => []],
                'Mollie\\Payment\\Api\\Webapi\\ResetCartInterface' => ['V1' => []],
                '\\Mollie\\Payment\\Api\\MagentoOrderRepositoryInterface' => ['V1' => []],
            ],
            'routes' => [
                '/V1/products' => ['GET' => $this->getRoute('Magento\\Catalog\\Api\\ProductRepositoryInterface')],
                '/V1/mollie/reset-cart/:hash' => ['POST' => $this->getRoute('Vendor\\Example')],
                '/V1/guest-carts/:cartId/mollie/payment-token' => ['GET' => $this->getRoute('Vendor\\Example')],
                '/V1/carts/mine/Mollie' => ['GET' => $this->getRoute('Vendor\\Example')],
                '/V1/orders/recurring' => [
                    'GET' => $this->getRoute('\\Mollie\\Payment\\Api\\MagentoOrderRepositoryInterface'),
                    'POST' => $this->getRoute('Magento\\Sales\\Api\\OrderRepositoryInterface'),
                ],
                '/V1/only-mollie' => ['GET' => $this->getRoute('Mollie\\Payment\\Api\\Webapi\\ResetCartInterface')],
                '/V1/molliefication' => ['GET' => $this->getRoute('Vendor\\Example')],
            ],
        ];

        $result = (new RemoveMollieRoutes())->afterRead($this->createStub(Reader::class), $config);

        $this->assertSame(['Magento\\Catalog\\Api\\ProductRepositoryInterface'], array_keys($result['services']));
        $this->assertSame(['/V1/products', '/V1/orders/recurring', '/V1/molliefication'], array_keys($result['routes']));
        $this->assertSame(['POST'], array_keys($result['routes']['/V1/orders/recurring']));
    }

    public function testAfterReadWithEmptyConfig(): void
    {
        $this->assertSame([], (new RemoveMollieRoutes())->afterRead($this->createStub(Reader::class), []));
    }

    private function getRoute(string $serviceClass): array
    {
        return ['service' => ['class' => $serviceClass, 'method' => 'execute'], 'resources' => ['anonymous' => true]];
    }
}
