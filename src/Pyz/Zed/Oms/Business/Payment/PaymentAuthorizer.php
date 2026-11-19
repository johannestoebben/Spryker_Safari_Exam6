<?php

/**
 * This file is part of the Spryker Commerce OS.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace Pyz\Zed\Oms\Business\Payment;

use Orm\Zed\Sales\Persistence\SpySalesOrder;
use Pyz\Zed\Oms\OmsConfig;
use Spryker\Shared\Log\LoggerTrait;

/**
 * Simulates a payment provider.
 *
 * The "provider" declines the payment when the billing address last name matches
 * `OmsConfig::getDeclinedPaymentLastName()` (default: "Invalid"), otherwise it authorizes it.
 * Because the result is derived from order data, the condition can re-evaluate it at any time.
 */
class PaymentAuthorizer implements PaymentAuthorizerInterface
{
    use LoggerTrait;

    /**
     * @var \Pyz\Zed\Oms\OmsConfig
     */
    protected OmsConfig $omsConfig;

    /**
     * @param \Pyz\Zed\Oms\OmsConfig $omsConfig
     */
    public function __construct(OmsConfig $omsConfig)
    {
        $this->omsConfig = $omsConfig;
    }

    /**
     * @param \Orm\Zed\Sales\Persistence\SpySalesOrder $salesOrderEntity
     *
     * @return bool
     */
    public function authorizePayment(SpySalesOrder $salesOrderEntity): bool
    {
        $isAuthorized = $this->isPaymentAuthorized($salesOrderEntity);

        $this->getLogger()->info(sprintf(
            '[CustomOrderProcess] Simulated payment authorization for order "%s": %s.',
            $salesOrderEntity->getOrderReference(),
            $isAuthorized ? 'authorized' : 'declined',
        ));

        return $isAuthorized;
    }

    /**
     * @param \Orm\Zed\Sales\Persistence\SpySalesOrder $salesOrderEntity
     *
     * @return bool
     */
    public function isPaymentAuthorized(SpySalesOrder $salesOrderEntity): bool
    {
        $billingAddressEntity = $salesOrderEntity->getBillingAddress();

        if ($billingAddressEntity === null) {
            return false;
        }

        return strcasecmp(
            trim((string)$billingAddressEntity->getLastName()),
            $this->omsConfig->getDeclinedPaymentLastName(),
        ) !== 0;
    }
}
