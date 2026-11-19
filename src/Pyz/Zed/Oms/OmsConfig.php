<?php

/**
 * This file is part of the Spryker Commerce OS.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace Pyz\Zed\Oms;

use Spryker\Zed\Oms\OmsConfig as SprykerOmsConfig;

class OmsConfig extends SprykerOmsConfig
{
    /**
     * @var string
     */
    protected const DECLINED_PAYMENT_LAST_NAME = 'Invalid';

    /**
     * Specification:
     * - Billing address last name that makes the simulated payment authorization of `CustomOrderProcess` fail.
     *
     * @api
     *
     * @return string
     */
    public function getDeclinedPaymentLastName(): string
    {
        return static::DECLINED_PAYMENT_LAST_NAME;
    }

    /**
     * @return string
     */
    public function getFallbackDisplayNamePrefix(): string
    {
        return 'oms.state.';
    }
}
