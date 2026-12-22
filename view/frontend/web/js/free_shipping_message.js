define([
    'jquery',
    'uiComponent',
    'ko',
    'Magento_Customer/js/customer-data',
    'Magento_Catalog/js/price-utils',
    'uiRegistry',
    'domReady'
], function ($, Component, ko, customerData, priceUtil, registry) {
    'use strict';

    return Component.extend({
        initialize: function (config) {
            this._super();
            config = config || {};
            var globalConfig = window.freeShippingConfig || {};
            this.message = ko.observable(config.message || '');
            this.subtotal = ko.observable(0);
            this.bar_percentage = ko.observable(0);
            this.display = ko.observable('block');
            this.isVisible = ko.observable(true);
            this.message_template = config.message_template || globalConfig.messageTemplate || '';
            this.limit = parseFloat(config.limit || globalConfig.limit || 0);
            this.free_shipping_by = config.free_shipping_by || globalConfig.freeShippingBy;
            this.limit_price = ko.observable("");
            this.subtotal_price = ko.observable("");

            // Module master switch (admin "Enable"): config from the cart page / checkout, or the minicart global config
            var enabled = config.hasOwnProperty('enabled') ? config.enabled
                : (globalConfig.hasOwnProperty('enabled') ? globalConfig.enabled : true);
            if (!enabled) {
                this.isVisible(false);
                return this;
            }

            var self = this;
            var cartData = customerData.get('cart');

            var updateCart = function (updatedCart) {
                if (!self.limit || !updatedCart || !updatedCart.items) {
                    return;
                }
                var subtotal = 0;
                var totalQty = 0;
                for (var i = 0; i < updatedCart.items.length; i++) {
                    var item = updatedCart.items[i];
                    var price = item.product_price_value && item.product_price_value.excl_tax
                        ? item.product_price_value.excl_tax
                        : item.product_price_value;
                    var qty = item.qty || 1;
                    subtotal += (parseFloat(price) || 0) * qty;
                    totalQty += qty;
                }

                var currentAmount = (self.free_shipping_by == 1) ? totalQty : subtotal;
                var perc = (currentAmount / self.limit) * 100;
                if (perc >= 100) {
                    self.display("none");
                    self.isVisible(false);
                    $("#free_shipping_message").hide();
                } else {
                    self.display("block");
                    self.isVisible(true);
                    $("#free_shipping_message").show();
                }
                self.subtotal(subtotal);
                self.bar_percentage(perc + "%");
                if (self.free_shipping_by == 2) {
                    var new_message = self.message_template ? self.message_template.replace("%s", priceUtil.formatPriceLocale(self.limit - subtotal)) : "";
                    self.limit_price(priceUtil.formatPriceLocale(self.limit));
                    self.subtotal_price(priceUtil.formatPriceLocale(subtotal));
                    if (subtotal < self.limit) {
                        self.message(new_message);
                    } else {
                        self.message(" ");
                    }
                } else {
                    self.message(self.message);
                }
            };

            cartData.subscribe(updateCart);
            updateCart(cartData());

            var sections = ['cart', 'checkout-data'];
            customerData.invalidate(sections);
            customerData.reload(sections, true);
            return this;
        }
    });
});
