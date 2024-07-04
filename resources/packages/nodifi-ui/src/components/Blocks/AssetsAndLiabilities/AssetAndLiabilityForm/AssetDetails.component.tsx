import { CurrencyField, FieldWrapper, LayoutGrid, LayoutGridItem, YearField } from '@/components';
import { AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType } from '@/schemas';
import { NodifiEnumKindsAsset } from '@/types/enums';
import { itemDoesNotExist, itemExists } from '@/utils';
import { Stack, TextField, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

type AssetDetailsProps = {
  kind: string;
};

export const AssetDetails = ({ kind }: AssetDetailsProps) => {
  const {
    control,
    formState: { errors },
    register,
  } = useFormContext<AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType>();

  return (
    <Stack spacing={1}>
      <Typography variant={'h3'}>Asset Details</Typography>

      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
        <FieldWrapper
          label={'Asset Value'}
          fieldId={'assetValue'}
          error={!!errors.assetDetails?.assetValue}
          errorMessage={errors.assetDetails?.assetValue?.message}
          renderField={(error, id) => (
            <CurrencyField id={id} control={control} error={error} name={'assetDetails.assetValue'} />
          )}
        />

        {itemExists([NodifiEnumKindsAsset.OtherVehicle], kind) && (
          <LayoutGridItem breakPoints={{ xs: 12, sm: 9 }}>
            <FieldWrapper
              label={'Description'}
              fieldId={'description'}
              error={!!errors.assetDetails?.description}
              errorMessage={errors.assetDetails?.description?.message}
              renderField={(error, id) => (
                <TextField
                  id={id}
                  error={error}
                  {...register('assetDetails.description', { shouldUnregister: true })}
                />
              )}
            />
          </LayoutGridItem>
        )}

        {itemDoesNotExist(
          [
            NodifiEnumKindsAsset.OtherVehicle,
            NodifiEnumKindsAsset.IndustrialPlantLathesEtc,
            NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
            NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
            NodifiEnumKindsAsset.ComputerHardware,
            NodifiEnumKindsAsset.POSSystems,
            NodifiEnumKindsAsset.SolarEquipment,
            NodifiEnumKindsAsset.OtherNotListed,
          ],
          kind
        ) && (
          <FieldWrapper
            label={'Year of Manufacture'}
            fieldId={'yearOfManufacture'}
            error={!!errors.assetDetails?.yearOfManufacture}
            errorMessage={errors.assetDetails?.yearOfManufacture?.message}
            renderField={(error, id) => (
              <YearField id={id} error={error} control={control} name={'assetDetails.yearOfManufacture'} />
            )}
          />
        )}

        {itemDoesNotExist(
          [
            NodifiEnumKindsAsset.OtherVehicle,
            NodifiEnumKindsAsset.IndustrialPlantLathesEtc,
            NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
            NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
            NodifiEnumKindsAsset.ComputerHardware,
            NodifiEnumKindsAsset.POSSystems,
            NodifiEnumKindsAsset.SolarEquipment,
            NodifiEnumKindsAsset.OtherNotListed,
          ],
          kind
        ) && (
          <FieldWrapper
            label={'Make'}
            fieldId={'make'}
            error={!!errors.assetDetails?.make}
            errorMessage={errors.assetDetails?.make?.message}
            renderField={(error, id) => <TextField id={id} error={error} {...register('assetDetails.make')} />}
          />
        )}

        {itemDoesNotExist(
          [
            NodifiEnumKindsAsset.OtherVehicle,
            NodifiEnumKindsAsset.IndustrialPlantLathesEtc,
            NodifiEnumKindsAsset.MaterialHandlingForkLiftsEtc,
            NodifiEnumKindsAsset.OfficeEquipmentCopiersEtc,
            NodifiEnumKindsAsset.ComputerHardware,
            NodifiEnumKindsAsset.POSSystems,
            NodifiEnumKindsAsset.SolarEquipment,
            NodifiEnumKindsAsset.OtherNotListed,
          ],
          kind
        ) && (
          <FieldWrapper
            label={'Model'}
            fieldId={'model'}
            error={!!errors.assetDetails?.model}
            errorMessage={errors.assetDetails?.model?.message}
            renderField={(error, id) => <TextField id={id} error={error} {...register('assetDetails.model')} />}
          />
        )}
      </LayoutGrid>
    </Stack>
  );
};
