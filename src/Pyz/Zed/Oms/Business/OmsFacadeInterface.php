<?php

/**
 * This file is part of the Spryker Commerce OS.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace Pyz\Zed\Oms\Business;

use Generated\Shared\Transfer\TimeoutProcessorTimeoutRequestTransfer;
use Generated\Shared\Transfer\TimeoutProcessorTimeoutResponseTransfer;
use Orm\Zed\Sales\Persistence\SpySalesOrder;
use Spryker\Zed\Oms\Business\OmsFacadeInterface as SprykerOmsFacadeInterface;

interface OmsFacadeInterface extends SprykerOmsFacadeInterface
{
    /**
     * Specification:
     * - Calculates the timeout based on the current time + the defined timeout.
     * - Returns `TimeoutProcessorTimeoutRequestTransfer` with timestamp when event should be triggered.
     * - Dummy implementation for presenting TimeoutProcessor behavior.
     *
     * @api
     *
     * @param \Generated\Shared\Transfer\TimeoutProcessorTimeoutRequestTransfer $timeoutProcessorTimeoutRequestTransfer
     *
     * @return \Generated\Shared\Transfer\TimeoutProcessorTimeoutResponseTransfer
     */
    public function calculateInitiationTimeout(
        TimeoutProcessorTimeoutRequestTransfer $timeoutProcessorTimeoutRequestTransfer,
    ): TimeoutProcessorTimeoutResponseTransfer;

    /**
     * Specification:
     * - Simulates the payment authorization for the given order.
     * - Declines the payment if the billing address last name equals `OmsConfig::getDeclinedPaymentLastName()`.
     * - Logs the result.
     * - Returns true if the payment was authorized.
     *
     * @api
     *
     * @param \Orm\Zed\Sales\Persistence\SpySalesOrder $salesOrderEntity
     *
     * @return bool
     */
    public function authorizePayment(SpySalesOrder $salesOrderEntity): bool;

    /**
     * Specification:
     * - Checks whether the payment of the given order is authorized (same rule as `authorizePayment()`).
     *
     * @api
     *
     * @param \Orm\Zed\Sales\Persistence\SpySalesOrder $salesOrderEntity
     *
     * @return bool
     */
    public function isPaymentAuthorized(SpySalesOrder $salesOrderEntity): bool;

    /**
     * Specification:
     * - Simulates handing over the given order items to a carrier.
     * - Logs the shipment.
     * - Returns the simulated tracking number.
     *
     * @api
     *
     * @param \Orm\Zed\Sales\Persistence\SpySalesOrder $salesOrderEntity
     * @param array<\Orm\Zed\Sales\Persistence\SpySalesOrderItem> $salesOrderItemEntities
     *
     * @return string
     */
    public function shipOrder(SpySalesOrder $salesOrderEntity, array $salesOrderItemEntities): string;
}
