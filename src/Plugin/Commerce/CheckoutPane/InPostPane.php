<?php

namespace Drupal\commerce_inpost\Plugin\Commerce\CheckoutPane;

use Drupal\address\AddressInterface;
use Drupal\commerce_checkout\Plugin\Commerce\CheckoutPane\CheckoutPaneBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\profile\Entity\Profile;
use Drupal\Core\Language\LanguageInterface;

/**
 * Add InPost Pane.
 *
 * @CommerceCheckoutPane(
 *   id = "commerce_inpost_checkout_pane",
 *   label = @Translation("InPost"),
 *   default_step = "order_information",
 *   wrapper_element = "fieldset",
 * )
 */
class InPostPane extends CheckoutPaneBase {

  /**
   * Add hidden fields for pane form to collect InPost point data.
   *
   * @inheritDoc
   */
  public function buildPaneForm(array $pane_form, FormStateInterface $form_state, array &$complete_form) {
    $inpost_point = $this->order->getData('inpost_point', []);
    $pane_form['commerce-inpost-wrapper'] = [
      '#type' => 'container',
      'commerce_inpost_point_name' => [
        '#type' => 'hidden',
        '#attributes' => ['id' => 'commerce-inpost-point-name'],
        '#default_value' => $inpost_point['name'] ?? '',
      ],
      'commerce_inpost_point_address_line1' => [
        '#type' => 'hidden',
        '#attributes' => ['id' => 'commerce-inpost-point-address-line1'],
        '#default_value' => $inpost_point['address_line1'] ?? '',
      ],
      'commerce_inpost_point_address_line2' => [
        '#type' => 'hidden',
        '#attributes' => ['id' => 'commerce-inpost-point-address-line2'],
        '#default_value' => $inpost_point['address_line2'] ?? '',
      ]
    ];

    $pane_form['#attached']['library'][] = 'commerce_inpost/commerce_inpost.geowidget';

    return $pane_form;
  }

  /**
   * Save InPost point name and address.
   *
   * @inheritDoc
   */
  public function submitPaneForm(array &$pane_form, FormStateInterface $form_state, array &$complete_form) {
    $values = $form_state->getValues();
    $inpost_point = $form_state->getValue($pane_form['#parents']);
    if(isset($values['shipping_information']['shipments'][0]['shipping_method'][0])) {
      $shipment_method = $values['shipping_information']['shipments'][0]['shipping_method'][0];
      if (isset($inpost_point['commerce-inpost-wrapper']['commerce_inpost_point_name'])
        && strpos($shipment_method, '--in_post') !== FALSE) {
        $this->setShippingProfile($inpost_point);
        $this->order->setData('inpost_point', [
          'name' => $inpost_point['commerce-inpost-wrapper']['commerce_inpost_point_name'],
          'address_line1' => $inpost_point['commerce-inpost-wrapper']['commerce_inpost_point_address_line1'],
          'address_line2' => $inpost_point['commerce-inpost-wrapper']['commerce_inpost_point_address_line2'],
        ]);
      }
      parent::submitPaneForm($pane_form, $form_state, $complete_form);
    }
  }

  /**
   * Create shipping profile based on the InPost point address and storing it in the order.
   *
   * @param array $inpost_point
   *   InPost point address.
   * @throws \Drupal\Core\Entity\EntityStorageException
   */
  public function setShippingProfile(array $inpost_point)
  {
    $shipments = $this->order->get('shipments')->referencedEntities();
    if (isset($shipments[0])) {
      $address = $shipments[0]->getShippingProfile()
        ->get('address')
        ->first();;
      $profile = Profile::create([
        'type' => 'customer',
        'uid' => $this->order->getCustomerId(),
        'address' => $this->shippingAddress($inpost_point, $address),
        'data' => [
          'copy_to_address_book' => FALSE,
        ],
      ]);
      $profile->save();
      $shipments = $this->order->get('shipments')->referencedEntities();
      $shipments[0]->setShippingProfile($profile);
      $shipments[0]->save();
    }
  }

  /**
   * Get shipping address from InPost point.
   *
   * @param array $inpost_point
   *   InPost point address.
   * @param AddressInterface $address
   *   Shipping address Item.
   *
   * @return array
   *   Shipping address for order.
   */
  public function shippingAddress(array $inpost_point, AddressInterface $address) {
    $language = \Drupal::languageManager()
      ->getCurrentLanguage(LanguageInterface::TYPE_CONTENT);
    return [
      'country_code' => $address->getCountryCode(),
      'langcode' => $language->getId(),
      'given_name' => t('InPost parcel lockers'),
      'family_name' =>$inpost_point['commerce-inpost-wrapper']['commerce_inpost_point_name'],
      'organization' => '',
      'address_line1' => $inpost_point['commerce-inpost-wrapper']['commerce_inpost_point_address_line1'],
      'address_line2' => '',
      'postal_code' => strlen($inpost_point['commerce-inpost-wrapper']['commerce_inpost_point_address_line2']) > 8 ?
        substr($inpost_point['commerce-inpost-wrapper']['commerce_inpost_point_address_line2'], 0, 6) :
        '',
      'locality' => strlen($inpost_point['commerce-inpost-wrapper']['commerce_inpost_point_address_line2']) > 8 ?
        substr($inpost_point['commerce-inpost-wrapper']['commerce_inpost_point_address_line2'], 7) :
        '',
      'additional_name' => $inpost_point['commerce-inpost-wrapper']['commerce_inpost_point_name'],
      'sorting_code' => NULL,
      'dependent_locality' => NULL,
      'administrative_area' => NULL,
    ];
  }

}
