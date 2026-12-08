<?php

namespace Pyz\Glue\AntelopeLocationBackendApi\Controller;

use Generated\Shared\Transfer\AntelopeLocationsBackendApiAttributesTransfer;
use Generated\Shared\Transfer\AntelopeLocationTransfer;
use Generated\Shared\Transfer\GlueRequestTransfer;
use Generated\Shared\Transfer\GlueResponseTransfer;
use Spryker\Glue\Kernel\Backend\Controller\AbstractBackendApiController;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * @method \Pyz\Glue\AntelopeLocationBackendApi\AntelopeLocationBackendApiFactory getFactory()
 */
class AntelopeLocationResourceController extends AbstractBackendApiController
{
    /**
     * GET /antelope-locations
     */
    public function getCollectionAction(GlueRequestTransfer $glueRequestTransfer): GlueResponseTransfer
    {
        $responseBuilder = $this->getFactory()->createAntelopeLocationResponseBuilder();

        try {
            $antelopeLocationCollectionTransfer = $this->getFactory()
                ->getAntelopeFacade()
                ->getAntelopeLocationCollection();
        } catch (Throwable $exception) {
            return $responseBuilder->createServerErrorResponse('Antelope locations could not be loaded.');
        }

        return $responseBuilder->createAntelopeLocationCollectionResponse($antelopeLocationCollectionTransfer);
    }

    /**
     * GET /antelope-locations/{id}
     */
    public function getAction(GlueRequestTransfer $glueRequestTransfer): GlueResponseTransfer
    {
        $responseBuilder = $this->getFactory()->createAntelopeLocationResponseBuilder();
        $idAntelopeLocation = $this->getFactory()->createAntelopeLocationValidator()
            ->parseId($glueRequestTransfer->getResource()?->getId());

        if ($idAntelopeLocation === null) {
            return $responseBuilder->createValidationErrorResponse(['Antelope location ID must be a positive integer.']);
        }

        try {
            $antelopeLocationTransfer = $this->getFactory()->getAntelopeFacade()->findLocationById($idAntelopeLocation);
        } catch (Throwable $exception) {
            return $responseBuilder->createServerErrorResponse('Antelope location could not be loaded.');
        }

        if (!$antelopeLocationTransfer) {
            return $responseBuilder->createNotFoundErrorResponse($idAntelopeLocation);
        }

        return $responseBuilder->createAntelopeLocationResponse($antelopeLocationTransfer);
    }

    /**
     * POST /antelope-locations
     */
    public function postAction(GlueRequestTransfer $glueRequestTransfer): GlueResponseTransfer
    {
        $responseBuilder = $this->getFactory()->createAntelopeLocationResponseBuilder();
        $attributesTransfer = $this->getAttributes($glueRequestTransfer);

        try {
            $errors = $this->getFactory()->createAntelopeLocationValidator()->validateAttributes($attributesTransfer);
            if ($errors !== []) {
                return $responseBuilder->createValidationErrorResponse($errors);
            }

            $antelopeLocationTransfer = $this->getFactory()->getAntelopeFacade()->createLocation(
                (new AntelopeLocationTransfer())->setLocationName(trim((string)$attributesTransfer->getLocationName())),
            );
        } catch (Throwable $exception) {
            return $responseBuilder->createServerErrorResponse('Antelope location could not be created.');
        }

        return $responseBuilder->createAntelopeLocationResponse($antelopeLocationTransfer, Response::HTTP_CREATED);
    }

    /**
     * PUT /antelope-locations/{id}
     */
    public function putAction(GlueRequestTransfer $glueRequestTransfer): GlueResponseTransfer
    {
        $responseBuilder = $this->getFactory()->createAntelopeLocationResponseBuilder();
        $validator = $this->getFactory()->createAntelopeLocationValidator();
        $idAntelopeLocation = $validator->parseId($glueRequestTransfer->getResource()?->getId());

        if ($idAntelopeLocation === null) {
            return $responseBuilder->createValidationErrorResponse(['Antelope location ID must be a positive integer.']);
        }

        $attributesTransfer = $this->getAttributes($glueRequestTransfer);

        try {
            if (!$this->getFactory()->getAntelopeFacade()->findLocationById($idAntelopeLocation)) {
                return $responseBuilder->createNotFoundErrorResponse($idAntelopeLocation);
            }

            $errors = $validator->validateAttributes($attributesTransfer, $idAntelopeLocation);
            if ($errors !== []) {
                return $responseBuilder->createValidationErrorResponse($errors);
            }

            $antelopeLocationResponseTransfer = $this->getFactory()->getAntelopeFacade()->updateLocation(
                (new AntelopeLocationTransfer())
                    ->setIdAntelopeLocation($idAntelopeLocation)
                    ->setLocationName(trim((string)$attributesTransfer->getLocationName())),
            );
        } catch (Throwable $exception) {
            return $responseBuilder->createServerErrorResponse('Antelope location could not be updated.');
        }

        if (!$antelopeLocationResponseTransfer->getIsSuccessful() || !$antelopeLocationResponseTransfer->getAntelopeLocation()) {
            // The location existed a moment ago, so it was removed concurrently.
            return $responseBuilder->createNotFoundErrorResponse($idAntelopeLocation);
        }

        return $responseBuilder->createAntelopeLocationResponse($antelopeLocationResponseTransfer->getAntelopeLocation());
    }

    /**
     * DELETE /antelope-locations/{id}
     */
    public function deleteAction(GlueRequestTransfer $glueRequestTransfer): GlueResponseTransfer
    {
        $responseBuilder = $this->getFactory()->createAntelopeLocationResponseBuilder();
        $idAntelopeLocation = $this->getFactory()->createAntelopeLocationValidator()
            ->parseId($glueRequestTransfer->getResource()?->getId());

        if ($idAntelopeLocation === null) {
            return $responseBuilder->createValidationErrorResponse(['Antelope location ID must be a positive integer.']);
        }

        try {
            $isDeleted = $this->getFactory()->getAntelopeFacade()->deleteLocation($idAntelopeLocation);
        } catch (Throwable $exception) {
            // E.g. a foreign key violation because antelopes still reference this location.
            return $responseBuilder->createServerErrorResponse('Antelope location could not be deleted.');
        }

        if (!$isDeleted) {
            return $responseBuilder->createNotFoundErrorResponse($idAntelopeLocation);
        }

        return $responseBuilder->createNoContentResponse();
    }

    protected function getAttributes(GlueRequestTransfer $glueRequestTransfer): ?AntelopeLocationsBackendApiAttributesTransfer
    {
        $attributesTransfer = $glueRequestTransfer->getResource()?->getAttributes();

        return $attributesTransfer instanceof AntelopeLocationsBackendApiAttributesTransfer ? $attributesTransfer : null;
    }
}
