<?php

namespace Drupal\wwm_utility\Plugin\Filter;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\filter\Attribute\Filter;
use Drupal\filter\FilterProcessResult;
use Drupal\filter\Plugin\FilterBase;
use Drupal\filter\Plugin\FilterInterface;
use Override;

/**
 * Provides a filter to display any HTML as plain text.
 */
#[Filter(
  id: "filter_wwm_utility_fa_element_cleanser",
  title: new TranslatableMarkup("Clean Font Awesome Elements"),
  description: new TranslatableMarkup('Clean font awesome elements (usually i tags) to remove contents to make it empty.'),
  type: FilterInterface::TYPE_TRANSFORM_IRREVERSIBLE,
  weight: -10
)]
class FilterFontAwesomeElementCleaner extends FilterBase {

  #[Override]
  public function process($text, $langcode) {
    $result = new FilterProcessResult($text);
    $dom = new \DOMDocument();

    $previous = libxml_use_internal_errors(TRUE);

    $dom->loadHTML(
      '<?xml encoding="UTF-8">' . $text,
      LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );

    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    $xpath = new \DOMXPath($dom);

    // Search for t tags with font awesome classes.
    $nodes = $xpath->query('//i[contains(concat(" ", normalize-space(@class), " "), " fa-")]');

    foreach ($nodes as $node) {
      foreach (iterator_to_array($node->childNodes) as $child) {
        if (
          $child instanceof \DOMText &&
          $child->nodeValue === "\u{00A0}"
        ) {
          $node->removeChild($child);
        }
      }
    }

    $result->setProcessedText($dom->saveHTML());

    return $result;
  }
}
