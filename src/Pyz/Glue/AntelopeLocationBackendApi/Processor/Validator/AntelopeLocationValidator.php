<?php

namespace Pyz\Glue\AntelopeLocationBackendApi\Processor\Validator;

use Generated\Shared\Transfer\AntelopeLocationCriteriaTransfer;
use Generated\Shared\Transfer\AntelopeLocationsBackendApiAttributesTransfer;
use Pyz\Glue\AntelopeLocationBackendApi\AntelopeLocationBackendApiConfig;
use Pyz\Zed\Antelope\Business\AntelopeFacadeInterface;

class AntelopeLocationValidator
{
    public function __construct(
        protected AntelopeFacadeInterface $antelopeFacade
    ) {
    }

    /**
     * Returns the ID as a positive integer, or null when it is not one.
     */
    public function parseId(?string $id): ?int
    {
        if ($id === null || !ctype_digit($id) || (int)$id <= 0) {
            return null;
        }

        return (int)$id;
    }

    /**
     * @return list<string> Validation error messages; empty when the attributes are valid.
     */
    public function validateAttributes(
        ?AntelopeLocationsBackendApiAttributesTransfer $attributesTransfer,
        ?int $idAntelopeLocationToIgnore = null
    ): array {
        $locationName = $attributesTransfer ? trim((string)$attributesTransfer->getLocationName()) : '';

        if ($locationName === '') {
            return ['Attribute "locationName" is required and must not be empty.'];
        }

        if (mb_strlen($locationName) > AntelopeLocationBackendApiConfig::LOCATION_NAME_MAX_LENGTH) {
            return [sprintf(
                'Attribute "locationName" must not be longer than %d characters.',
                AntelopeLocationBackendApiConfig::LOCATION_NAME_MAX_LENGTH,
            )];
        }

        $existingLocationResponseTransfer = $this->antelopeFacade->getAntelopeLocation(
            (new AntelopeLocationCriteriaTransfer())->setLocationName($locationName),
        );
        $existingLocationTransfer = $existingLocationResponseTransfer->getAntelopeLocation();

        if (
            $existingLocationResponseTransfer->getIsSuccessful()
            && $existingLocationTransfer
            && $existingLocationTransfer->getIdAntelopeLocation() !== $idAntelopeLocationToIgnore
        ) {
            return [sprintf('An antelope location named "%s" already exists.', $locationName)];
        }

        return [];
    }
}
