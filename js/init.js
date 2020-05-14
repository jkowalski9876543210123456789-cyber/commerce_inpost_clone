/**
 * @file
 */

(function (Drupal, $) {
  Drupal.behaviors.commerce_inpost = {
    attach: function (context, settings) {

      var editForm = $('[id^=edit-shipping-information-shipping-profile-address-wrapperr]', context);
      var profile = $("div[data-drupal-selector='edit-shipping-information-shipping-profile-rendered']", context);

      /**
       * Initialize InPost geowidget.
       */
      function init() {
        if ($.type(window.easyPack) !== 'undefined') {
          easyPack.init({
            defaultLocale: 'pl',
            mapType: 'osm',
            searchType: 'osm',
            points: {
              types: ['parcel_locker']
            },
            map: {
              initialTypes: ['parcel_locker']
            }
          });
        }
      }

      /**
       * Set selected point address as customer shipping profile.
       * @param point
       */
      function setShippingProfile(point) {
        $("input[id*='edit-shipping-information-shipping-profile-address-0-address-address-line1']").val(point.address.line1);
        $("input[id*='edit-shipping-information-shipping-profile-address-0-address-address-line2']").val(Drupal.t('InPost parcel lockers') + ' ' + point.name);
        $("input[id*='edit-shipping-information-shipping-profile-address-0-address-postal-code']").val(point.address_details.post_code);
        $("input[id*='edit-shipping-information-shipping-profile-address-0-address-locality']").val(point.address_details.city);
      }

      /**
       * Change selected address in shipping profile rendered.
       * @param point
       */
      function setAddress(point) {
        $('span.address-line1').text(point.address.line1 + ' ' + Drupal.t('InPost parcel lockers') + ' ' + point.name);
        $('span.postal-code').text(point.address_details.post_code);
        $('span.locality').text(point.address_details.city);
      }

      /**
       * Open modal with geowidget.
       */
      function openModal() {
        init();
        easyPack.modalMap(function (point, modal) {
          modal.closeModal();
          $('#commerce-inpost-point-name').val(point.name);
          $('#commerce-inpost-point-address-line1').val(point.address.line1);
          $('#commerce-inpost-point-address-line2').val(point.address.line2);
          if(!$.isEmptyObject(editForm)) {
            setShippingProfile(point);
          }
          if(!$.isEmptyObject(profile)) {
            setAddress(point);
          }

        }, {width: 700, height: 600});
      }

      // Open modal when shipping InPost selected as default
      $("input[id*='-in-post']:checked", context).once('commerce_inpost').each(function () {
        openModal();
      });

      // Open modal when shipping InPost selected
      $("input[id*='-in-post']", context).on('change', openModal);
    }
  };
})(Drupal, jQuery);
