CONTENTS OF THIS FILE
---------------------

 * Introduction
 * Requirements
 * Installation
 * Configuration
 * Maintainers

INTRODUCTION
------------

This module allows to use InPost parcel lockers shippment (see more: https://inpost.pl/)

REQUIREMENTS
------------

This module adds InPost shipping provider to Drupal commerce,
so it requires commerce and commerc_shipping modules.
You need to download/install them first in order to use this module.

INSTALLATION
------------

Install normally as other modules are installed. For Support:
https://www.drupal.org/docs/8/extending-drupal/installing-contributed-modules

CONFIGURATION
----------------------
You need to configure commerce_shipping module first.

Go to admin/commerce/shipping-methods and create a shipping method
which use the InPost Shipping plugin.

Go to admin/commerce/config/checkout-flows and edit your checkout flow, ex:
/admin/commerce/config/checkout-flows/manage/shipping
By default InPost is placed under the "Order information", you can
customize it by drag&drop to the preffered section.

MAINTAINERS:
----------------------
Maintainers:
Tomasz Makiel https://www.drupal.org/u/tmakiel
Mariusz Andrzejewski https://drupal.org/u/sayco
Piotr Kamieniecki https://www.drupal.org/u/piotrkamieniecki
