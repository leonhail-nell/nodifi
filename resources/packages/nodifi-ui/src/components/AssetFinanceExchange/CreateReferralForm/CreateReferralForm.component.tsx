import { CurrencyField, FieldWrapper, LayoutGrid, LayoutGridItem, ToggleButtonField } from '@/components';
import { CommercialLoanTypeOptions, ConsumerLoanTypeOptions } from '@/constants';
import { CreateReferralWizardSchemaType } from '@/schemas';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import {
  Autocomplete,
  Box,
  Checkbox,
  Divider,
  FormControlLabel,
  FormHelperText,
  Stack,
  TextField,
  ToggleButton,
  Typography,
} from '@mui/material';
import { t } from 'i18next';
import { useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';

export const CreateReferralForm = () => {
  const {
    register,
    control,
    setValue,
    watch,
    formState: { errors },
  } = useFormContext<CreateReferralWizardSchemaType>();

  const isBusinessUse = watch('createReferralForm.isBusinessUse');
  const loanType = watch('createReferralForm.loanType');
  const isNovatedLease = watch('createReferralForm.isNovatedLease');

  const enabledNovatedLease = useMemo(
    () => !isBusinessUse && loanType === NodifiEnumKindsPurchase.MotorVehicle,
    [isBusinessUse, loanType]
  );
  const loanTypeOptions = useMemo(
    () => (isBusinessUse ? CommercialLoanTypeOptions : ConsumerLoanTypeOptions),
    [isBusinessUse]
  );

  return (
    <Stack spacing={2}>
      <Stack spacing={2}>
        <Stack>
          <Typography variant={'h4'}>Lending Requirements</Typography>
          <Typography color={'text.secondary'}>Provide some background on your client’s needs for finance.</Typography>
        </Stack>

        <LayoutGrid container breakPoints={{ xs: 12, sm: 6 }} columnSpacing={3} rowSpacing={2}>
          <FieldWrapper
            fieldId={'loanAmount'}
            label={'Preffered Loan Amount'}
            error={!!errors?.createReferralForm?.loanAmount}
            errorMessage={errors?.createReferralForm?.loanAmount?.message}
            renderField={(error) => (
              <CurrencyField
                id="loanAmount"
                name="createReferralForm.loanAmount"
                control={control}
                error={error}
                decimalScale={2}
              />
            )}
          />

          <FieldWrapper
            fieldId={'isBusinessUse'}
            label="Is this for more than 50% business use?"
            error={!!errors?.createReferralForm?.isBusinessUse}
            errorMessage={errors?.createReferralForm?.isBusinessUse?.message}
            renderField={() => (
              <ToggleButtonField
                id={'isBusinessUse'}
                name={'createReferralForm.isBusinessUse'}
                control={control}
                exclusive
              >
                <ToggleButton value={true}>Yes</ToggleButton>
                <ToggleButton value={false}>No</ToggleButton>
              </ToggleButtonField>
            )}
          />

          <FieldWrapper
            fieldId={'loanType'}
            label={'What is the loan type?'}
            error={!!errors?.createReferralForm?.loanType}
            errorMessage={errors?.createReferralForm?.loanType?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'createReferralForm.loanType'}
                render={({ field: { value, onChange, ref, ...field } }) => (
                  <Autocomplete
                    id={'loanType'}
                    options={loanTypeOptions}
                    groupBy={(option) => option.category}
                    getOptionLabel={(option) => option.label}
                    value={loanTypeOptions.find((loan) => loan.value === value) ?? null}
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    autoSelect={false}
                    onChange={(_, selected) => {
                      onChange(selected?.value);
                      if (!enabledNovatedLease) {
                        setValue('createReferralForm.isNovatedLease', false);
                      }
                    }}
                    {...field}
                    renderInput={(params) => <TextField {...params} error={error} inputRef={ref} />}
                    renderGroup={(params) => (
                      <li key={params.key}>
                        <Divider />
                        <Box sx={(theme) => ({ paddingX: 2, paddingY: 1, color: theme.palette.text.secondary })}>
                          {t(`kinds:${params.group}`)}
                        </Box>
                        <ul style={{ padding: 0 }}>{params.children}</ul>
                      </li>
                    )}
                  />
                )}
              />
            )}
          />

          <FieldWrapper
            fieldId={'isNovatedLease'}
            label="Novated Lease?"
            tooltip={'Only available when the loan is for a motor vehicle and not for business use.'}
            error={!!errors?.createReferralForm?.isNovatedLease}
            errorMessage={errors?.createReferralForm?.isNovatedLease?.message}
            renderField={() => (
              <ToggleButtonField
                id={'isNovatedLease'}
                name={'createReferralForm.isNovatedLease'}
                control={control}
                disabled={!enabledNovatedLease}
                exclusive
              >
                <ToggleButton value={true}>Yes</ToggleButton>
                <ToggleButton value={false}>No</ToggleButton>
              </ToggleButtonField>
            )}
          />

          {isNovatedLease ? (
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FieldWrapper
                fieldId={'employerName'}
                label={'Employer Name'}
                error={!!errors?.createReferralForm?.employerName}
                errorMessage={errors?.createReferralForm?.employerName?.message}
                renderField={(error) => (
                  <TextField
                    id={'employerName'}
                    {...register('createReferralForm.employerName', { shouldUnregister: true })}
                    error={error}
                  />
                )}
              />
            </LayoutGridItem>
          ) : null}

          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <FieldWrapper
              fieldId={'submissionNotes'}
              label={'Submission Notes'}
              error={!!errors?.createReferralForm?.submissionNotes}
              errorMessage={errors?.createReferralForm?.submissionNotes?.message}
              renderField={(error) => (
                <TextField
                  id={'submissionNotes'}
                  rows={4}
                  multiline
                  {...register('createReferralForm.submissionNotes')}
                  error={error}
                />
              )}
            />
          </LayoutGridItem>
        </LayoutGrid>
      </Stack>
      <Stack spacing={2}>
        <Stack>
          <Typography variant={'h4'}>Client Details</Typography>
          <Typography color={'text.secondary'}>
            These will be used let us get in contact for the referral, please ensure you have permission to pass any
            personal details onto us.
          </Typography>
        </Stack>

        <LayoutGrid container breakPoints={{ xs: 12, sm: 6 }} columnSpacing={3} rowSpacing={2}>
          <FieldWrapper
            fieldId={'firstName'}
            label={'Fist Name'}
            error={!!errors?.createReferralForm?.firstName}
            errorMessage={errors?.createReferralForm?.firstName?.message}
            renderField={(error) => (
              <TextField id={'firstName'} {...register('createReferralForm.firstName')} error={error} />
            )}
          />

          <FieldWrapper
            fieldId={'lastName'}
            label={'Last Name'}
            error={!!errors?.createReferralForm?.lastName}
            errorMessage={errors?.createReferralForm?.lastName?.message}
            renderField={(error) => (
              <TextField id={'lastName'} {...register('createReferralForm.lastName')} error={error} />
            )}
          />

          <FieldWrapper
            fieldId={'mobileNumber'}
            label={'Mobile Number'}
            error={!!errors?.createReferralForm?.mobileNumber}
            errorMessage={errors?.createReferralForm?.mobileNumber?.message}
            renderField={(error) => (
              <TextField id={'mobileNumber'} {...register('createReferralForm.mobileNumber')} error={error} />
            )}
          />

          <FieldWrapper
            fieldId={'otherContactNumber'}
            label={'Other Contact Number'}
            error={!!errors?.createReferralForm?.otherContactNumber}
            errorMessage={errors?.createReferralForm?.otherContactNumber?.message}
            renderField={(error) => (
              <TextField
                id={'otherContactNumber'}
                {...register('createReferralForm.otherContactNumber')}
                error={error}
              />
            )}
          />

          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <FieldWrapper
              fieldId={'email'}
              label={'Email'}
              error={!!errors?.createReferralForm?.email}
              errorMessage={errors?.createReferralForm?.email?.message}
              renderField={(error) => (
                <TextField id={'email'} {...register('createReferralForm.email')} error={error} />
              )}
            />
          </LayoutGridItem>

          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <FormControlLabel
              control={
                <Checkbox
                  onChange={(_, value) =>
                    setValue('createReferralForm.isSupplyClientDetails', value, { shouldValidate: true })
                  }
                />
              }
              label="I have obtained permission to supply these client details"
            />
            {errors?.createReferralForm?.isSupplyClientDetails && (
              <FormHelperText error>{errors.createReferralForm.isSupplyClientDetails?.message}</FormHelperText>
            )}
          </LayoutGridItem>
        </LayoutGrid>
      </Stack>
    </Stack>
  );
};
