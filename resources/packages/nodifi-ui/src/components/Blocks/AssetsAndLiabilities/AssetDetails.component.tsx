import { Stack, TextField, Typography } from '@mui/material';
import { NodifiEnumKindsAsset } from '@nodifi/types';
import { useFormContext } from 'react-hook-form';
import { AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType } from '../../../schemas';
import { itemDoesNotExist, itemExists } from '../../../utils';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { YearField } from '../../Forms/YearField.component';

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
          error={!!errors.value}
          errorMessage={errors.value?.message}
          renderField={(error, id) => <CurrencyField id={id} control={control} error={error} name={'value'} />}
        />

        {itemExists([NodifiEnumKindsAsset.OtherVehicle], kind) && (
          <LayoutGridItem breakPoints={{ xs: 12, sm: 9 }}>
            <FieldWrapper
              label={'Description'}
              fieldId={'description'}
              error={!!errors.description}
              errorMessage={errors.description?.message}
              renderField={(error, id) => (
                <TextField id={id} error={error} {...register('description', { shouldUnregister: true })} />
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
            fieldId={'year'}
            error={!!errors.year}
            errorMessage={errors.year?.message}
            renderField={(error, id) => <YearField id={id} error={error} control={control} name={'year'} />}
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
            error={!!errors.make}
            errorMessage={errors.make?.message}
            renderField={(error, id) => <TextField id={id} error={error} {...register('make')} />}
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
            error={!!errors.model}
            errorMessage={errors.model?.message}
            renderField={(error, id) => <TextField id={id} error={error} {...register('model')} />}
          />
        )}
      </LayoutGrid>
    </Stack>
  );
};
