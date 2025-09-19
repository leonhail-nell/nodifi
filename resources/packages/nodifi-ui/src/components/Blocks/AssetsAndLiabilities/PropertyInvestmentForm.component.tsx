import { Stack } from '@mui/material';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { AssetsAndLiabilitiesPropertyInvestmentFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CheckButton } from '../../Forms/CheckButtonField/CheckButton.component';
import { CheckButtonField } from '../../Forms/CheckButtonField/CheckButtonField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { CustomerPropertyInvestment } from './CustomerPropertyInvestment.component';
import { DefaultPropertyInvestment } from './DefaultPropertyInvestment.component';

type PropertyInvestmentFormProps = {
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  unmappedLiabilities?: App.ApplicationForms.AssetsAndLiabilities.Data.Responses.LiabilityFormData[];
  isCustomerPortal: boolean;
};

export const PropertyInvestmentForm = ({
  applicants,
  unmappedLiabilities = [],
  isCustomerPortal,
}: PropertyInvestmentFormProps) => {
  const {
    control,
    getValues,
    setValue,
    formState: { errors },
  } = useFormContext<AssetsAndLiabilitiesPropertyInvestmentFormSchemaType>();

  const showAssignTo = useMemo(() => applicants && applicants.length > 1, [applicants]);

  return (
    <Stack flex={1} spacing={2} mb={3}>
      {showAssignTo && (
        <LayoutGrid columnSpacing={3} rowSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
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
        <CustomerPropertyInvestment
          applicants={applicants}
          control={control}
          getValues={getValues}
          setValue={setValue}
        />
      ) : (
        <DefaultPropertyInvestment
          applicants={applicants}
          control={control}
          getValues={getValues}
          setValue={setValue}
          unmappedLiabilities={unmappedLiabilities}
        />
      )}
    </Stack>
  );
};
