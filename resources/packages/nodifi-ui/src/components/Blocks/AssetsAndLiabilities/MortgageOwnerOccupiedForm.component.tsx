import { Stack } from '@mui/material';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CheckButton } from '../../Forms/CheckButtonField/CheckButton.component';
import { CheckButtonField } from '../../Forms/CheckButtonField/CheckButtonField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { CustomerOwnerOccupied } from './CustomerOwnerOccupied.component';
import { DefaultOwnerOccupied } from './DefaultOwnerOccupied.component';

export type MortgageOwnerOccupiedFormProps = {
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  unmappedLiabilities?: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.LiabilityFormData[];
  isCustomerPortal: boolean;
};

export const MortgageOwnerOccupiedForm = ({
  applicants,
  unmappedLiabilities = [],
  isCustomerPortal,
}: MortgageOwnerOccupiedFormProps) => {
  const {
    control,
    formState: { errors },
  } = useFormContext<AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType>();

  const showAssignTo = useMemo(() => applicants && applicants.length > 1, [applicants]);

  return (
    <Stack flex={1} spacing={2} mb={3}>
      {showAssignTo && (
        <LayoutGrid columnSpacing={3} rowGap={2} breakPoints={{ xs: 12, md: 6 }}>
          <FieldWrapper
            label={'Assign to'}
            fieldId={'assignedTo'}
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

      {isCustomerPortal ? (
        <CustomerOwnerOccupied control={control} errors={errors} />
      ) : (
        <DefaultOwnerOccupied control={control} unmappedLiabilities={unmappedLiabilities} />
      )}
    </Stack>
  );
};
