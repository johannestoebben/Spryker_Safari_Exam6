<?php

namespace Pyz\Glue\AntelopeLocationBackendApi\Plugin;

use Generated\Shared\Transfer\AntelopeLocationsBackendApiAttributesTransfer;
use Generated\Shared\Transfer\GlueResourceMethodCollectionTransfer;
use Generated\Shared\Transfer\GlueResourceMethodConfigurationTransfer;
use Pyz\Glue\AntelopeLocationBackendApi\AntelopeLocationBackendApiConfig;
use Pyz\Glue\AntelopeLocationBackendApi\Controller\AntelopeLocationResourceController;
use Spryker\Glue\GlueApplication\Plugin\GlueApplication\Backend\AbstractResourcePlugin;
use Spryker\Glue\GlueJsonApiConventionExtension\Dependency\Plugin\JsonApiResourceInterface;

/**
 * Exposes `antelope-locations` in the Glue Backend API (JSON:API convention):
 * - GET    /antelope-locations       -> getCollectionAction
 * - GET    /antelope-locations/{id}  -> getAction
 * - POST   /antelope-locations       -> postAction
 * - PUT    /antelope-locations/{id}  -> putAction
 * - DELETE /antelope-locations/{id}  -> deleteAction
 *
 * @method \Pyz\Glue\AntelopeLocationBackendApi\AntelopeLocationBackendApiFactory getFactory()
 */
class AntelopeLocationResource extends AbstractResourcePlugin implements JsonApiResourceInterface
{
    public function getType(): string
    {
        return AntelopeLocationBackendApiConfig::RESOURCE_ANTELOPE_LOCATIONS;
    }

    public function getController(): string
    {
        return AntelopeLocationResourceController::class;
    }

    public function getDeclaredMethods(): GlueResourceMethodCollectionTransfer
    {
        return (new GlueResourceMethodCollectionTransfer())
            ->setGetCollection(
                (new GlueResourceMethodConfigurationTransfer())
                    ->setAction('getCollectionAction')
                    ->setAttributes(AntelopeLocationsBackendApiAttributesTransfer::class),
            )
            ->setGet(
                (new GlueResourceMethodConfigurationTransfer())
                    ->setAction('getAction')
                    ->setAttributes(AntelopeLocationsBackendApiAttributesTransfer::class),
            )
            ->setPost(
                (new GlueResourceMethodConfigurationTransfer())
                    ->setAction('postAction')
                    ->setAttributes(AntelopeLocationsBackendApiAttributesTransfer::class),
            )
            ->setPut(
                (new GlueResourceMethodConfigurationTransfer())
                    ->setAction('putAction')
                    ->setAttributes(AntelopeLocationsBackendApiAttributesTransfer::class),
            )
            ->setDelete(
                (new GlueResourceMethodConfigurationTransfer())
                    ->setAction('deleteAction'),
            );
    }
}
