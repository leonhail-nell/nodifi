import { FieldWrapper, KeyValue, LayoutGrid, ReferralPartnerCard } from '@/components';
import { LMGAssetFinance, ReferralTypeOptions } from '@/constants';
import { useGetReferralHubs } from '@/hooks';
import { CreateReferralWizardSchemaType } from '@/schemas';
import { FormControlLabel, FormHelperText, Radio, RadioGroup, Stack, Typography } from '@mui/material';
import { t } from 'i18next';
import { useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';

export const CreateReferralSummaryForm = () => {
  const { items, isSuccess } = useGetReferralHubs({ perPage: 6 });

  const {
    control,
    watch,
    formState: { errors },
    setValue,
  } = useFormContext<CreateReferralWizardSchemaType>();

  const createReferralForm = watch('createReferralForm');
  const isBusinessUse = watch('createReferralForm.isBusinessUse');
  const selectedReferralHubId = watch('createReferralFormSummary.referralHubId');

  const referralHub = useMemo(
    () => items.find((referralHub) => referralHub.id.toString() === selectedReferralHubId),
    [selectedReferralHubId, items]
  );
  const showReferralType = useMemo(
    () => referralHub?.name.includes(LMGAssetFinance) && isBusinessUse,
    [isBusinessUse, referralHub]
  );

  return (
    <Stack spacing={3}>
      <Stack spacing={2}>
        <Typography variant={'h4'}>Referral Summary</Typography>
        <LayoutGrid spacing={3} breakPoints={{ xs: 12, sm: 4, md: 3 }}>
          <KeyValue
            keyText="Client Name"
            valueText={`${createReferralForm.firstName} ${createReferralForm.lastName}`}
          />
          <KeyValue keyText="Mobile Number" valueText={createReferralForm.mobileNumber} />
          <KeyValue keyText="Email" valueText={createReferralForm.email} />
          <KeyValue keyText="Preffered Loan Amount" valueText={createReferralForm.loanAmount} />
          {isBusinessUse && <KeyValue keyText="For greater than 50% business use" valueText={'Yes'} />}
          <KeyValue keyText="Loan Purpose" valueText={t(`kinds:${createReferralForm.loanType}`)} />
        </LayoutGrid>
      </Stack>

      <Stack spacing={2}>
        <Typography variant={'h4'}>Select the partner to send this referral to.</Typography>
        <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
          {isSuccess &&
            items.map((referralHub) => (
              <ReferralPartnerCard
                key={referralHub.id}
                referralHubId={referralHub.id.toString()}
                name={referralHub.name}
                logo={referralHub.logoPath || ''}
                loanTypes={referralHub.loanTypes}
                selected={selectedReferralHubId}
                onSelect={(selected) =>
                  setValue('createReferralFormSummary.referralHubId', selected, { shouldValidate: true })
                }
              />
            ))}
        </LayoutGrid>
        {errors?.createReferralFormSummary?.referralHubId && (
          <FormHelperText error>{errors.createReferralFormSummary.referralHubId?.message}</FormHelperText>
        )}
      </Stack>

      {showReferralType && (
        <FieldWrapper
          fieldId={'referralType'}
          label={'LMG Asset Finance Referral Type'}
          fullWidth
          error={!!errors?.createReferralFormSummary?.referralType}
          errorMessage={errors?.createReferralFormSummary?.referralType?.message}
          renderField={() => (
            <Controller
              name={`createReferralFormSummary.referralType`}
              control={control}
              render={({ field }) => (
                <RadioGroup {...field}>
                  <Stack spacing={1} pt={1}>
                    {ReferralTypeOptions.map((referral) => (
                      <FormControlLabel
                        key={referral.value}
                        value={referral.value}
                        control={<Radio />}
                        label={
                          <Stack>
                            <Typography variant={'body2'}>{referral.title}</Typography>
                            <Typography>{referral.subTitle}</Typography>
                          </Stack>
                        }
                      />
                    ))}
                  </Stack>
                </RadioGroup>
              )}
            />
          )}
        />
      )}
    </Stack>
  );
};
