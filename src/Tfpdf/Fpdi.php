<?php

/**
 * This file is part of FPDI
 *
 * @package   Syntaxic\PdfImporter
 * @copyright Copyright (c) 2026 Syntaxic (https://syntaxic.cloud)
 * @license   http://opensource.org/licenses/mit-license The MIT License
 */

namespace Syntaxic\PdfImporter\Tfpdf;

use Syntaxic\PdfImporter\FpdfTrait;
use Syntaxic\PdfImporter\FpdiTrait;

/**
 * Class Fpdi
 *
 * This class let you import pages of existing PDF documents into a reusable structure for tFPDF.
 */
class Fpdi extends FpdfTpl
{
    use FpdiTrait;
    use FpdfTrait;

    /**
     * FPDI version
     *
     * @string
     */
    const VERSION = '2.6.6';
}
