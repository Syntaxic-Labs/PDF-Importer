<?php

/**
 * This file is part of FPDI
 *
 * @package   Syntaxic\PdfImporter
 * @copyright Copyright (c) 2026 Syntaxic (https://syntaxic.cloud)
 * @license   http://opensource.org/licenses/mit-license The MIT License
 */

namespace Syntaxic\PdfImporter\PdfParser\Type;

/**
 * Class representing PDF token object
 */
class PdfToken extends PdfType
{
    /**
     * Helper method to create an instance.
     *
     * @param string $token
     * @return self
     */
    public static function create($token)
    {
        $v = new self();
        $v->value = $token;

        return $v;
    }

    /**
     * Ensures that the passed value is a PdfToken instance.
     *
     * @param mixed $token
     * @return self
     * @throws PdfTypeException
     */
    public static function ensure($token)
    {
        return PdfType::ensureType(self::class, $token, 'Token value expected.');
    }
}
