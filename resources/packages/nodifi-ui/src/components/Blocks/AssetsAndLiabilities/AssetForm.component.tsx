import { Autocomplete, Stack, TextField, Typography } from '@mui/material';
import { NodifiEnumKindsAsset, NodifiEnumValuesFinancialInstitution } from '@nodifi/types';
import { Controller, useFormContext } from 'react-hook-form';
import { AssetsAndLiabilitiesAssetFormSchemaType } from '../../../schemas';
import { itemExists } from '../../../utils';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { CheckButton } from '../../Forms/CheckButtonField/CheckButton.component';
import { CheckButtonField } from '../../Forms/CheckButtonField/CheckButtonField.component';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';

type AssetFormProps = {
  kind: string;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
};

export const AssetForm = ({ kind, applicants }: AssetFormProps) => {
  const {
    register,
    control,
    watch,
    resetField,
    formState: { errors },
  } = useFormContext<AssetsAndLiabilitiesAssetFormSchemaType>();

  const financialInstitution = watch('financialInstitution');

  const showAssignTo = applicants && applicants.length > 1;

  return (
    <Stack flex={1}>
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

      <Stack spacing={1}>
        <Typography variant={'h3'}>Asset Details</Typography>

        <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
          <FieldWrapper
            label={'Asset Value'}
            fieldId={'value'}
            error={!!errors.value}
            errorMessage={errors.value?.message}
            renderField={(error) => <CurrencyField id={'assetValue'} control={control} error={error} name={'value'} />}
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
              error={!!errors.financialInstitution}
              errorMessage={errors.financialInstitution?.message}
              renderField={(error) => (
                <Controller
                  shouldUnregister
                  control={control}
                  name={'financialInstitution'}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id={'financialInstitution'}
                      onChange={(_, data) => {
                        onChange(data ?? null);
                        resetField('otherInstitution', { defaultValue: '' });
                      }}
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
                error={!!errors.otherInstitution}
                errorMessage={errors.otherInstitution?.message}
                renderField={() => <TextField id={'otherInstitution'} {...register('otherInstitution')} />}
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
                error={!!errors.description}
                errorMessage={errors.description?.message}
                renderField={() => (
                  <TextField id={'description'} {...register('description', { shouldUnregister: true })} />
                )}
              />
            </LayoutGridItem>
          )}
        </LayoutGrid>
      </Stack>
    </Stack>
  );
};
