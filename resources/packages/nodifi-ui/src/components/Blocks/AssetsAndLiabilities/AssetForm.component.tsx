import {
  CheckButton,
  CheckButtonField,
  CurrencyField,
  FieldWrapper,
  LayoutGrid,
  LayoutGridItem,
  PageActions,
} from '@/components';
import { useApplicants } from '@/hooks';
import { NodifiEnumKindsAsset, NodifiEnumValuesFinancialInstitution } from '@/types/enums';
import { itemExists } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, Stack, TextField, Typography } from '@mui/material';
import { useCallback, useEffect } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { z } from 'zod';

type AssetFormProps = {
  kind: string;
  household?: boolean;
};

const assetFormSchema = z.object({
  assignTo: z.array(z.string()).min(1),
  assetDetails: z.object({
    assetValue: z.string(),
    financialInstitution: z.string().nullable(),
    otherInstitution: z.string(),
    description: z.string(),
  }),
});

type AssetFormSchemaType = z.infer<typeof assetFormSchema>;

export const AssetForm = ({ kind, household = false }: AssetFormProps) => {
  const { application } = useParams();
  const { data: applicants, isSuccess } = useApplicants(application);
  const navigate = useNavigate();

  const {
    register,
    control,
    setValue,
    watch,
    handleSubmit,
    formState: { errors },
  } = useForm<AssetFormSchemaType>({
    resolver: zodResolver(assetFormSchema),
    defaultValues: {
      assignTo: [],
      assetDetails: {
        assetValue: '',
        financialInstitution: null,
        otherInstitution: '',
        description: '',
      },
    },
    mode: 'onBlur',
  });

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => console.log('Success!', data),
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [handleSubmit]);

  const financialInstitution = watch('assetDetails.financialInstitution');

  const showAssignTo = applicants && applicants.length > 1;

  useEffect(() => {
    if (isSuccess && household) {
      setValue(
        'assignTo',
        applicants.map((applicant) => applicant.entity.id)
      );
    }
  }, [applicants, household, isSuccess, setValue]);

  return (
    <Stack height={'100%'}>
      <Stack flex={1}>
        {showAssignTo && (
          <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 6 }}>
            <FieldWrapper
              label="Assigned to"
              fieldId="assignedTo"
              error={!!errors.assignTo}
              errorMessage={errors.assignTo?.message}
              renderField={() => (
                <CheckButtonField control={control} name={'assignTo'}>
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

        <Stack spacing={1}>
          <Typography variant={'h3'}>Asset Details</Typography>

          <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
            <FieldWrapper
              label={'Asset Value'}
              fieldId={'assetValue'}
              error={!!errors.assetDetails?.assetValue}
              errorMessage={errors.assetDetails?.assetValue?.message}
              renderField={(error) => (
                <CurrencyField id={'assetValue'} control={control} error={error} name={'assetDetails.assetValue'} />
              )}
            />

            {itemExists(
              [
                NodifiEnumKindsAsset.BusinessAccount,
                NodifiEnumKindsAsset.PersonalAccount,
                NodifiEnumKindsAsset.TermDeposit,
                NodifiEnumKindsAsset.HomeContents,
              ],
              kind
            ) && (
              <FieldWrapper
                label={'Financial Institution'}
                fieldId={'financialInstitution'}
                error={!!errors.assetDetails?.financialInstitution}
                errorMessage={errors.assetDetails?.financialInstitution?.message}
                renderField={(error) => (
                  <Controller
                    shouldUnregister
                    control={control}
                    name={'assetDetails.financialInstitution'}
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        id={'financialInstitution'}
                        onChange={(_, data) => onChange(data ?? null)}
                        value={value ?? null}
                        isOptionEqualToValue={(option, value) => option === value}
                        options={Object.values(NodifiEnumValuesFinancialInstitution)}
                        renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                )}
              />
            )}

            {itemExists(
              [
                NodifiEnumKindsAsset.BusinessAccount,
                NodifiEnumKindsAsset.PersonalAccount,
                NodifiEnumKindsAsset.TermDeposit,
                NodifiEnumKindsAsset.HomeContents,
              ],
              kind
            ) &&
              financialInstitution === NodifiEnumValuesFinancialInstitution.Other && (
                <FieldWrapper
                  label={'Other Institution'}
                  fieldId={'otherInstitution'}
                  error={!!errors.assetDetails?.otherInstitution}
                  errorMessage={errors.assetDetails?.otherInstitution?.message}
                  renderField={() => (
                    <TextField
                      id={'otherInstitution'}
                      {...register('assetDetails.otherInstitution', { shouldUnregister: true })}
                    />
                  )}
                />
              )}

            {itemExists(
              [
                NodifiEnumKindsAsset.OtherInvestment,
                NodifiEnumKindsAsset.GoodwillOfBusiness,
                NodifiEnumKindsAsset.ManagedFunds,
                NodifiEnumKindsAsset.Shares,
                NodifiEnumKindsAsset.OtherVehicle,
              ],
              kind
            ) && (
              <LayoutGridItem breakPoints={{ xs: 12, sm: 9 }}>
                <FieldWrapper
                  label={'Description'}
                  fieldId={'description'}
                  error={!!errors.assetDetails?.description}
                  errorMessage={errors.assetDetails?.description?.message}
                  renderField={() => (
                    <TextField
                      id={'description'}
                      {...register('assetDetails.description', { shouldUnregister: true })}
                    />
                  )}
                />
              </LayoutGridItem>
            )}
          </LayoutGrid>
        </Stack>
      </Stack>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate('../'),
        }}
      />
    </Stack>
  );
};
