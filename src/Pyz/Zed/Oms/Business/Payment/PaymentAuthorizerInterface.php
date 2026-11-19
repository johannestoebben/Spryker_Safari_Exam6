<?php

/**
 * This file is part of the Spryker Commerce OS.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace Pyz\Zed\Oms\Business\Payment;

use Orm\Zed\Sales\Persistence\SpySalesOrder;

interface PaymentAuthorizerInterface
{
    /**
     * @param \Orm\Zed\Sales\Persistence\SpySalesOrder $salesOrderEntity
     *
     * @return bool
     */
    public function authorizePayment(SpySalesOrder $salesOrderEntity): bool;

    /**
     * @param \Orm\Zed\Sales\Persistence\SpySalesOrder $salesOrderEntity
     *
     * @return bool
     */
    public function isPaymentAuthorized(SpySalesOrder $salesOrderEntity): bool;
}
