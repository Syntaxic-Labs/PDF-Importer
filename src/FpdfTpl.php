<?php

/**
 * This file is part of FPDI
 *
 * @package   Syntaxic\PdfImporter
 * @copyright Copyright (c) 2026 Syntaxic (https://syntaxic.cloud)
 * @license   http://opensource.org/licenses/mit-license The MIT License
 */

namespace Syntaxic\PdfImporter;

/**
 * Class FpdfTpl
 *
 * This class adds a templating feature to FPDF.
 */
class FpdfTpl extends \FPDF
{
    use FpdfTplTrait;
}
