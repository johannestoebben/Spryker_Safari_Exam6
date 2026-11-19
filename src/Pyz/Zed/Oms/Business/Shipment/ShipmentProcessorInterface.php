<?php

/**
 * This file is part of the Spryker Commerce OS.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace Pyz\Zed\Oms\Business\Shipment;

use Orm\Zed\Sales\Persistence\SpySalesOrder;

interface ShipmentProcessorInterface
{
    /**
     * @param \Orm\Zed\Sales\Persistence\SpySalesOrder $salesOrderEntity
     * @param array<\Orm\Zed\Sales\Persistence\SpySalesOrderItem> $salesOrderItemEntities
     *
     * @return string Simulated tracking number.
     */
    public function shipOrder(SpySalesOrder $salesOrderEntity, array $salesOrderItemEntities): string;
}
