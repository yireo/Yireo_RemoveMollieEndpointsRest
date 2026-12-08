# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.0.0] - 08 December 2026
### Added
- Remove every Mollie Web API route (any route with a `mollie` path segment or a `Mollie\` service class) and the Mollie services, so REST, SOAP, async/bulk and Swagger no longer expose them
- Declare the ext-pcre and PHPUnit dependencies and complete the composer.json metadata (PHP 8.2–8.5, magento/framework ^102 || ^103)
