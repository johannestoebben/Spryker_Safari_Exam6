<?php

/**
 * This file is part of the Spryker Commerce OS.
 * For full license information, please view the LICENSE file that was distributed with this source code.
 */

namespace Pyz\Zed\Oms\Business;

use Pyz\Zed\Oms\Business\Calculator\InitiationTimeoutCalculator;
use Pyz\Zed\Oms\Business\Calculator\TimeoutProcessorTimeoutCalculatorInterface;
use Pyz\Zed\Oms\Business\Payment\PaymentAuthorizer;
use Pyz\Zed\Oms\Business\Payment\PaymentAuthorizerInterface;
use Pyz\Zed\Oms\Business\Shipment\ShipmentProcessor;
use Pyz\Zed\Oms\Business\Shipment\ShipmentProcessorInterface;
use Spryker\Zed\Oms\Business\OmsBusinessFactory as SprykerOmsBusinessFactory;

/**
 * @method \Spryker\Zed\Oms\Persistence\OmsQueryContainerInterface getQueryContainer()
 * @method \Spryker\Zed\Oms\Persistence\OmsEntityManagerInterface getEntityManager()
 * @method \Pyz\Zed\Oms\OmsConfig getConfig()
 * @method \Spryker\Zed\Oms\Persistence\OmsRepositoryInterface getRepository()
 */
class OmsBusinessFactory extends SprykerOmsBusinessFactory
{
    /**
     * @return \Pyz\Zed\Oms\Business\Calculator\TimeoutProcessorTimeoutCalculatorInterface
     */
    public function createInitiationTimeoutCalculator(): TimeoutProcessorTimeoutCalculatorInterface
    {
        return new InitiationTimeoutCalculator();
    }

    /**
     * @return \Pyz\Zed\Oms\Business\Payment\PaymentAuthorizerInterface
     */
    public function createPaymentAuthorizer(): PaymentAuthorizerInterface
    {
        return new PaymentAuthorizer($this->getConfig());
    }

    /**
     * @return \Pyz\Zed\Oms\Business\Shipment\ShipmentProcessorInterface
     */
    public function createShipmentProcessor(): ShipmentProcessorInterface
    {
        return new ShipmentProcessor();
    }
}
