<?php

namespace Pyz\Glue\AntelopeLocationBackendApi;

use Pyz\Glue\AntelopeLocationBackendApi\Processor\ResponseBuilder\AntelopeLocationResponseBuilder;
use Pyz\Glue\AntelopeLocationBackendApi\Processor\Validator\AntelopeLocationValidator;
use Pyz\Zed\Antelope\Business\AntelopeFacadeInterface;
use Spryker\Glue\Kernel\Backend\AbstractBackendApiFactory;

class AntelopeLocationBackendApiFactory extends AbstractBackendApiFactory
{
    public function getAntelopeFacade(): AntelopeFacadeInterface
    {
        return $this->getProvidedDependency(AntelopeLocationBackendApiDependencyProvider::FACADE_ANTELOPE);
    }

    public function createAntelopeLocationResponseBuilder(): AntelopeLocationResponseBuilder
    {
        return new AntelopeLocationResponseBuilder();
    }

    public function createAntelopeLocationValidator(): AntelopeLocationValidator
    {
        return new AntelopeLocationValidator($this->getAntelopeFacade());
    }
}
