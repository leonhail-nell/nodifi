import Add from '@mui/icons-material/Add';
import { Button, Divider, Stack, ToggleButton, Typography } from '@mui/material';
import { NodifiEnumKindsLiability } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { Control, FieldErrors, useFieldArray, useWatch } from 'react-hook-form';
import { MAX_LIABILITIES } from '../../../constants';
import { AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { AddressField } from '../../Forms/AddressField/AddressField.component';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';
import { MortgageOwnerOccupiedLiabilityDetailsForm } from './MortgageOwnerOccupiedLiabilityDetailsForm.component';

export type CustomerOwnerOccupiedProps = {
  control: Control<AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType>;
  errors: FieldErrors<AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType>;
};

export const CustomerOwnerOccupied = ({ control, errors }: CustomerOwnerOccupiedProps) => {
  const {
    fields: liabilities,
    append: appendLiability,
    remove: removeLiability,
  } = useFieldArray({
    control,
    name: 'liabilities',
    keyName: '_id',
  });

  const handleAddLiability = useCallback(() => {
    appendLiability({
      amountOwing: '',
      amountFinanced: '',
      financialInstitution: null,
      otherInstitution: '',
      toBePaidOut: null,
      paymentAmount: '',
      paymentFrequency: null,
    });
  }, [appendLiability]);

  const ownedOutright = useWatch({
    control,
    name: 'ownedOutright',
  });

  const isBelowMaximumLiabilities = useMemo(() => liabilities.length <= MAX_LIABILITIES, [liabilities]);

  return (
    <Stack flex={1} spacing={2}>
      <Stack spacing={1}>
        <Typography variant={'h3'}>Asset Details</Typography>

        <LayoutGrid spacing={1} breakPoints={{ xs: 12, md: 3 }}>
          <FieldWrapper
            label={'Asset Value'}
            fieldId={'assetValue'}
            error={!!errors.value}
            errorMessage={errors.value?.message}
            renderField={(error, id) => <CurrencyField id={id} control={control} error={error} name={'value'} />}
          />

          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <AddressField fieldId={'address'} />
          </LayoutGridItem>

          <LayoutGridItem breakPoints={{ xs: 12, md: 3 }}>
            <FieldWrapper
              fieldId={'isOwnedOutright'}
              label={'Is this property owned outright?'}
              error={!!errors?.ownedOutright}
              errorMessage={errors?.ownedOutright?.message}
              renderField={(_e, id) => (
                <ToggleButtonField
                  id={id}
                  name={'ownedOutright'}
                  control={control}
                  exclusive
                  onChange={(_e, value) => (value ? removeLiability() : handleAddLiability())}
                >
                  <ToggleButton value={true}>Yes</ToggleButton>
                  <ToggleButton value={false}>No</ToggleButton>
                </ToggleButtonField>
              )}
            />
          </LayoutGridItem>
        </LayoutGrid>
      </Stack>

      {!ownedOutright && (
        <Stack spacing={1}>
          <Typography variant={'h3'}>Liability Details</Typography>

          {liabilities.length > 0 &&
            liabilities.map((liability, index) => (
              <MortgageOwnerOccupiedLiabilityDetailsForm
                index={index}
                key={liability.id || liability._id}
                hideRemoveButton={index === 0}
                onRemoveLiability={() => removeLiability(index)}
                hideToBePaidOut
              />
            ))}

          <Divider />

          {isBelowMaximumLiabilities && (
            <Stack spacing={2} alignItems={'flex-start'}>
              <Typography color={'textSecondary'}>
                You can add additional loans against this asset if required.
              </Typography>

              <Button
                key={NodifiEnumKindsLiability.MortgageOwnerOccupied}
                variant={'light'}
                startIcon={<Add />}
                onClick={handleAddLiability}
              >
                Mortgage
              </Button>
            </Stack>
          )}
        </Stack>
      )}
    </Stack>
  );
};
