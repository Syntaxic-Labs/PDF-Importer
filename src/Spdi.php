<?php

/**
 * This file is part of FPDI
 *
 * @package   Syntaxic\PdfImporter
 * @copyright Copyright (c) 2026 Syntaxic (https://syntaxic.cloud)
 * @license   http://opensource.org/licenses/mit-license The MIT License
 */

namespace Syntaxic\PdfImporter;

use Syntaxic\PdfImporter\PdfParser\CrossReference\CrossReferenceException;
use Syntaxic\PdfImporter\PdfParser\PdfParserException;
use Syntaxic\PdfImporter\PdfParser\Type\PdfIndirectObject;
use Syntaxic\PdfImporter\PdfParser\Type\PdfNull;

/**
 * Class Spdi
 *
 * This class let you import pages of existing PDF documents into a reusable structure for FPDF.
 */
class Spdi extends FpdfTpl
{
    use SpdiTrait;
    use FpdfTrait;

    /**
     * FPDI version
     *
     * @string
     */
    const VERSION = '2.6.6';
}
