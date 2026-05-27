<?php

/**
 * This file is part of FPDI
 *
 * @package   Syntaxic\PdfImporter
 * @copyright Copyright (c) 2026 Syntaxic (https://syntaxic.cloud)
 * @license   http://opensource.org/licenses/mit-license The MIT License
 */

namespace Syntaxic\PdfImporter\PdfParser\CrossReference;

use Syntaxic\PdfImporter\PdfParser\Type\PdfDictionary;

/**
 * ReaderInterface for cross-reference readers.
 */
interface ReaderInterface
{
    /**
     * Get an offset by an object number.
     *
     * @param int $objectNumber
     * @return int|bool False if the offset was not found.
     */
    public function getOffsetFor($objectNumber);

    /**
     * Get the trailer related to this cross reference.
     *
     * @return PdfDictionary
     */
    public function getTrailer();
}
