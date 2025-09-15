import Add from '@mui/icons-material/Add';
import { Box, Button, Stack, Typography } from '@mui/material';
import { memo, useCallback, useMemo } from 'react';
import { Control, useFieldArray, useWatch } from 'react-hook-form';
import { MAX_LIABILITIES } from '../../../constants';
import { AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType } from '../../../schemas';
import { MortgageOwnerOccupiedAssetDetailsForm } from './MortgageOwnerOccupiedAssetDetailsForm.component';
import { MortgageOwnerOccupiedLiabilityDetailsForm } from './MortgageOwnerOccupiedLiabilityDetailsForm.component';
import { UnmappedLiabilitiesTable } from './UnmappedLiabilitiesTable.component';

export type DefaultOwnerOccupiedProps = {
  control: Control<AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType>;
  unmappedLiabilities: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.LiabilityFormData[];
};

export const DefaultOwnerOccupied = memo<DefaultOwnerOccupiedProps>(({ control, unmappedLiabilities }) => {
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

  const availableLiabilities = useMemo(
    () =>
      unmappedLiabilities.filter(
        (liability) => !liabilities.some((formLiability) => formLiability.id === liability.id)
      ),
    [liabilities, unmappedLiabilities]
  );

  const isBelowMaximumLiabilities = useMemo(() => liabilities.length <= MAX_LIABILITIES, [liabilities]);

  const handleMergeLiability = useCallback(
    (liability: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.LiabilityFormData) => {
      const {
        id,
        amountOwing,
        amountFinanced,
        financialInstitution,
        otherInstitution,
        toBePaidOut,
        paymentAmount,
        paymentFrequency,
      } = liability;

      appendLiability({
        amountOwing: amountOwing?.value ?? '',
        amountFinanced: amountFinanced?.value ?? '',
        financialInstitution,
        otherInstitution,
        toBePaidOut,
        paymentAmount: paymentAmount?.value ?? '',
        paymentFrequency,
        id,
      });
    },
    [appendLiability]
  );

  return (
    <Stack flex={1} spacing={2}>
      <MortgageOwnerOccupiedAssetDetailsForm />

      {!ownedOutright && (
        <Stack spacing={1}>
          <Typography variant={'h3'}>Liability Details</Typography>

          {liabilities.length > 0 ? (
            liabilities.map((liability, index) => (
              <MortgageOwnerOccupiedLiabilityDetailsForm
                index={index}
                key={liability.id}
                hideRemoveButton={index === 0}
                onRemoveLiability={() => removeLiability(index)}
              />
            ))
          ) : (
            <Typography color={'text.secondary'}>No linked liability.</Typography>
          )}

          {isBelowMaximumLiabilities && (
            <Box>
              <Button variant="light" startIcon={<Add />} onClick={handleAddLiability}>
                Liability
              </Button>
            </Box>
          )}

          {availableLiabilities.length > 0 && (
            <UnmappedLiabilitiesTable liabilities={availableLiabilities} onClick={handleMergeLiability} />
          )}
        </Stack>
      )}
    </Stack>
  );
});
