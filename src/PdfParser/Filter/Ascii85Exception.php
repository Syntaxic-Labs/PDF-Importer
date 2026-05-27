<?php

/**
 * This file is part of FPDI
 *
 * @package   Syntaxic\PdfImporter
 * @copyright Copyright (c) 2026 Syntaxic (https://syntaxic.cloud)
 * @license   http://opensource.org/licenses/mit-license The MIT License
 */

namespace Syntaxic\PdfImporter\PdfParser\Filter;

/**
 * Exception for Ascii85 filter class
 */
class Ascii85Exception extends FilterException
{
    /**
     * @var integer
     */
    const ILLEGAL_CHAR_FOUND = 0x0301;

    /**
     * @var integer
     */
    const ILLEGAL_LENGTH = 0x0302;
}
