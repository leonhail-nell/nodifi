import { CheckButton, CheckButtonField, CurrencyField, FieldWrapper, LayoutGrid, LayoutGridItem } from '@/components';
import { AssetsAndLiabilitiesAssetFormSchemaType } from '@/schemas';
import { NodifiEnumKindsAsset, NodifiEnumValuesFinancialInstitution } from '@/types/enums';
import { itemExists } from '@/utils';
import { Autocomplete, Stack, TextField, Typography } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';

type AssetFormProps = {
  kind: string;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  household?: boolean;
};

export const AssetForm = ({ kind, applicants }: AssetFormProps) => {
  const {
    register,
    control,
    watch,
    formState: { errors },
  } = useFormContext<AssetsAndLiabilitiesAssetFormSchemaType>();

  const financialInstitution = watch('assetDetails.financialInstitution');

  const showAssignTo = applicants && applicants.length > 1;

  return (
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
              NodifiEnumKindsAsset.BusinessEquity,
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
                  <TextField id={'description'} {...register('assetDetails.description', { shouldUnregister: true })} />
                )}
              />
            </LayoutGridItem>
          )}
        </LayoutGrid>
      </Stack>
    </Stack>
  );
};
