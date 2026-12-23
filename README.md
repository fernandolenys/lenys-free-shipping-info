# Mage2 Module Lenys FreeShippingInfo

    ``lenys/module-freeshippinginfo``

 - [Main Functionalities](#markdown-header-main-functionalities)
 - [Installation](#markdown-header-installation)
 - [Configuration](#markdown-header-configuration)
 - [Specifications](#markdown-header-specifications)
 - [Attributes](#markdown-header-attributes)


## Main Functionalities
Add  free shipping message in cart

## Installation
\* = in production please use the `--keep-generated` option

### Type 1: Zip file

 - Unzip the zip file in `app/code/Lenys`
 - Enable the module by running `php bin/magento module:enable Lenys_FreeShippingInfo`
 - Apply database updates by running `php bin/magento setup:upgrade`\*
 - Flush the cache by running `php bin/magento cache:flush`

### Type 2: Composer

 - Make the module available in a composer repository for example:
    - private repository `repo.magento.com`
    - public repository `packagist.org`
    - public github repository as vcs
 - Add the composer repository to the configuration by running `composer config repositories.repo.magento.com composer https://repo.magento.com/`
 - Install the module composer by running `composer require lenys/module-freeshippinginfo`
 - enable the module by running `php bin/magento module:enable Lenys_FreeShippingInfo`
 - apply database updates by running `php bin/magento setup:upgrade`\*
 - Flush the cache by running `php bin/magento cache:flush`


## Configuration

 - message (lenys_freeshipping/message/message)
 - free shipping methods (lenys_freeshipping/message/free_shipping_methods): methods set to zero when the minimum purchase amount is reached; none selected = all methods


## Specifications

 - Block
	- Cart > cart.phtml

 - Helper
	- Lenys\FreeShippingInfo\Helper\Data


## Attributes



