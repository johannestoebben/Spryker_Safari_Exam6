<?php

namespace Pyz\Glue\AntelopeLocationBackendApi;

use Spryker\Glue\Kernel\AbstractBundleConfig;

class AntelopeLocationBackendApiConfig extends AbstractBundleConfig
{
    /**
     * @var string
     */
    public const RESOURCE_ANTELOPE_LOCATIONS = 'antelope-locations';

    /**
     * Must match the column size of `pyz_antelope_location.location_name`.
     *
     * @var int
     */
    public const LOCATION_NAME_MAX_LENGTH = 120;

    /**
     * @var string
     */
    public const ERROR_CODE_LOCATION_NOT_FOUND = '5401';

    /**
     * @var string
     */
    public const ERROR_CODE_VALIDATION_FAILED = '5402';

    /**
     * @var string
     */
    public const ERROR_CODE_SERVER_ERROR = '5403';
}
