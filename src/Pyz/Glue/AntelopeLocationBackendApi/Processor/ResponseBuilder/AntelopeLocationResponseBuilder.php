<?php

namespace Pyz\Glue\AntelopeLocationBackendApi\Processor\ResponseBuilder;

use Generated\Shared\Transfer\AntelopeLocationCollectionTransfer;
use Generated\Shared\Transfer\AntelopeLocationsBackendApiAttributesTransfer;
use Generated\Shared\Transfer\AntelopeLocationTransfer;
use Generated\Shared\Transfer\GlueErrorTransfer;
use Generated\Shared\Transfer\GlueResourceTransfer;
use Generated\Shared\Transfer\GlueResponseTransfer;
use Pyz\Glue\AntelopeLocationBackendApi\AntelopeLocationBackendApiConfig;
use Symfony\Component\HttpFoundation\Response;

class AntelopeLocationResponseBuilder
{
    public function createAntelopeLocationResponse(
        AntelopeLocationTransfer $antelopeLocationTransfer,
        int $httpStatus = Response::HTTP_OK
    ): GlueResponseTransfer {
        return (new GlueResponseTransfer())
            ->setHttpStatus($httpStatus)
            ->addResource($this->mapAntelopeLocationToGlueResource($antelopeLocationTransfer));
    }

    public function createAntelopeLocationCollectionResponse(
        AntelopeLocationCollectionTransfer $antelopeLocationCollectionTransfer
    ): GlueResponseTransfer {
        $glueResponseTransfer = (new GlueResponseTransfer())->setHttpStatus(Response::HTTP_OK);

        foreach ($antelopeLocationCollectionTransfer->getAntelopeLocations() as $antelopeLocationTransfer) {
            $glueResponseTransfer->addResource($this->mapAntelopeLocationToGlueResource($antelopeLocationTransfer));
        }

        return $glueResponseTransfer;
    }

    public function createNoContentResponse(): GlueResponseTransfer
    {
        return (new GlueResponseTransfer())->setHttpStatus(Response::HTTP_NO_CONTENT);
    }

    public function createNotFoundErrorResponse(int $idAntelopeLocation): GlueResponseTransfer
    {
        return $this->createErrorResponse(
            Response::HTTP_NOT_FOUND,
            AntelopeLocationBackendApiConfig::ERROR_CODE_LOCATION_NOT_FOUND,
            sprintf('Antelope location with ID %d was not found.', $idAntelopeLocation),
        );
    }

    /**
     * @param list<string> $messages
     */
    public function createValidationErrorResponse(array $messages): GlueResponseTransfer
    {
        $glueResponseTransfer = (new GlueResponseTransfer())->setHttpStatus(Response::HTTP_BAD_REQUEST);

        foreach ($messages as $message) {
            $glueResponseTransfer->addError(
                (new GlueErrorTransfer())
                    ->setStatus(Response::HTTP_BAD_REQUEST)
                    ->setCode(AntelopeLocationBackendApiConfig::ERROR_CODE_VALIDATION_FAILED)
                    ->setMessage($message),
            );
        }

        return $glueResponseTransfer;
    }

    public function createServerErrorResponse(string $message): GlueResponseTransfer
    {
        return $this->createErrorResponse(
            Response::HTTP_INTERNAL_SERVER_ERROR,
            AntelopeLocationBackendApiConfig::ERROR_CODE_SERVER_ERROR,
            $message,
        );
    }

    protected function createErrorResponse(int $httpStatus, string $code, string $message): GlueResponseTransfer
    {
        return (new GlueResponseTransfer())
            ->setHttpStatus($httpStatus)
            ->addError(
                (new GlueErrorTransfer())
                    ->setStatus($httpStatus)
                    ->setCode($code)
                    ->setMessage($message),
            );
    }

    protected function mapAntelopeLocationToGlueResource(AntelopeLocationTransfer $antelopeLocationTransfer): GlueResourceTransfer
    {
        $attributesTransfer = (new AntelopeLocationsBackendApiAttributesTransfer())
            ->setLocationName($antelopeLocationTransfer->getLocationName());

        return (new GlueResourceTransfer())
            ->setType(AntelopeLocationBackendApiConfig::RESOURCE_ANTELOPE_LOCATIONS)
            ->setId((string)$antelopeLocationTransfer->getIdAntelopeLocation())
            ->setAttributes($attributesTransfer);
    }
}
