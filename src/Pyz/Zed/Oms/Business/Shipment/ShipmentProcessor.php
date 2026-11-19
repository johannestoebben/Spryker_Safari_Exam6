<?php

/**
 * This file is part of the Spryker Commerce OS.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace Pyz\Zed\Oms\Business\Shipment;

use Orm\Zed\Sales\Persistence\SpySalesOrder;
use Spryker\Shared\Log\LoggerTrait;

/**
 * Simulates handing the order over to a carrier.
 */
class ShipmentProcessor implements ShipmentProcessorInterface
{
    use LoggerTrait;

    /**
     * @var string
     */
    protected const TRACKING_NUMBER_PREFIX = 'TRK-';

    /**
     * @param \Orm\Zed\Sales\Persistence\SpySalesOrder $salesOrderEntity
     * @param array<\Orm\Zed\Sales\Persistence\SpySalesOrderItem> $salesOrderItemEntities
     *
     * @return string
     */
    public function shipOrder(SpySalesOrder $salesOrderEntity, array $salesOrderItemEntities): string
    {
        $trackingNumber = static::TRACKING_NUMBER_PREFIX . strtoupper(bin2hex(random_bytes(5)));

        $skus = array_map(
            static fn ($salesOrderItemEntity): string => (string)$salesOrderItemEntity->getSku(),
            $salesOrderItemEntities,
        );

        $this->getLogger()->info(sprintf(
            '[CustomOrderProcess] Order "%s" shipped with tracking number %s (items: %s).',
            $salesOrderEntity->getOrderReference(),
            $trackingNumber,
            implode(', ', $skus),
        ));

        return $trackingNumber;
    }
}
