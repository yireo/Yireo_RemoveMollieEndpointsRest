<?php

declare(strict_types=1);

namespace Yireo\RemoveMollieEndpointsRest\Plugin;

use Magento\Webapi\Model\Config\Converter;
use Magento\Webapi\Model\Config\Reader;

class RemoveMollieRoutes
{
    public function afterRead(Reader $subject, array $result): array
    {
        foreach ($result[Converter::KEY_ROUTES] ?? [] as $url => $routes) {
            if (preg_match('#/mollie(/|$)#i', (string)$url)) {
                unset($result[Converter::KEY_ROUTES][$url]);
                continue;
            }

            foreach ($routes as $httpMethod => $route) {
                $serviceClass = (string)($route[Converter::KEY_SERVICE][Converter::KEY_SERVICE_CLASS] ?? '');
                if ($this->isMollieClass($serviceClass)) {
                    unset($result[Converter::KEY_ROUTES][$url][$httpMethod]);
                }
            }

            if (empty($result[Converter::KEY_ROUTES][$url])) {
                unset($result[Converter::KEY_ROUTES][$url]);
            }
        }

        foreach (array_keys($result[Converter::KEY_SERVICES] ?? []) as $serviceClass) {
            if ($this->isMollieClass((string)$serviceClass)) {
                unset($result[Converter::KEY_SERVICES][$serviceClass]);
            }
        }

        return $result;
    }

    private function isMollieClass(string $className): bool
    {
        return str_starts_with(ltrim($className, '\\'), 'Mollie\\');
    }
}
