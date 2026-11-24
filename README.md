# Yireo RemoveMollieEndpointsRest

**Magento 2 module to remove the REST API endpoints that are added by the Mollie Payment extension**

### Installation
```bash
composer require yireo/magento2-remove-mollie-endpoints-rest
bin/magento module:enable Yireo_RemoveMollieEndpointsRest
bin/magento cache:clean config webapi
```

### What is removed
From the Web API configuration (used by REST, SOAP, the async/bulk API and Swagger), this module removes:

- every route with a `mollie` path segment (for instance `/V1/mollie/transaction/start`, `/V1/mollie/get-order/:hash`, `/V1/carts/mine/mollie/payment-token` and `/V1/guest-carts/:cartId/mollie/payment-token`);
- every route and service of a `Mollie\` service class (for instance `/V1/mollie/orders/recurring`).

### Warning
The Luma checkout of Mollie (`payment-token.js`) and the Mollie point-of-sale page (`mollie/checkout/pointofsale`) call these REST endpoints. Only use this module with a checkout that does not need them (for instance Loki Checkout or Hyvä Checkout). The GraphQL endpoints of Mollie can be removed with [Yireo_RemoveMollieEndpointsGraphQl](https://github.com/yireo/Yireo_RemoveMollieEndpointsGraphQl).
