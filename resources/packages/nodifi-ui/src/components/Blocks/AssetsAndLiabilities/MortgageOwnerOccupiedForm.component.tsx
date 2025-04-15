import Add from '@mui/icons-material/Add';
import { Box, Button, Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useFieldArray, useFormContext } from 'react-hook-form';
import { MAX_LIABILITIES } from '../../../constants';
import { AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CheckButton } from '../../Forms/CheckButtonField/CheckButton.component';
import { CheckButtonField } from '../../Forms/CheckButtonField/CheckButtonField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { MortgageOwnerOccupiedAssetDetailsForm } from './MortgageOwnerOccupiedAssetDetailsForm.component';
import { MortgageOwnerOccupiedLiabilityDetailsForm } from './MortgageOwnerOccupiedLiabilityDetailsForm.component';

export type MortgageOwnerOccupiedFormProps = {
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
};

export const MortgageOwnerOccupiedForm = ({ applicants }: MortgageOwnerOccupiedFormProps) => {
  const {
    control,
    watch,
    formState: { errors },
  } = useFormContext<AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType>();

  const {
    fields: liabilities,
    append: appendLiability,
    remove: removeLiability,
  } = useFieldArray({
    control,
    name: 'liabilities',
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

  const ownedOutright = watch('ownedOutright');

  const showAssignTo = applicants && applicants.length > 1;

  return (
    <Stack flex={1} spacing={1} mb={3}>
      {showAssignTo && (
        <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 6 }}>
          <FieldWrapper
            label="Assigned to"
            fieldId="assignedTo"
            error={!!errors.assignedTo}
            errorMessage={errors.assignedTo?.message}
            renderField={() => (
              <CheckButtonField control={control} name={'assignedTo'}>
                {applicants.map((applicant) => (
                  <CheckButton
                    fullWidth
                    key={applicant.entity.id}
                    title={applicant.entity.name}
                    subtitle={applicant.kind.name}
                    value={applicant.entity.id}
                  />
                ))}
              </CheckButtonField>
            )}
          />
        </LayoutGrid>
      )}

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

          {liabilities.length <= MAX_LIABILITIES && (
            <Box>
              <Button variant="light" startIcon={<Add />} onClick={handleAddLiability}>
                Liability
              </Button>
            </Box>
          )}
        </Stack>
      )}
    </Stack>
  );
};
