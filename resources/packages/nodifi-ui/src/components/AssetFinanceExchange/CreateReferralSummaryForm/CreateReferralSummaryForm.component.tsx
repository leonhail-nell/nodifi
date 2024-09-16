import { FieldWrapper, KeyValue, LayoutGrid, ReferralOtherPartnerCard, ReferralPartnerCard } from '@/components';
import { ReferralTypeOptions } from '@/constants';
import { CreateReferralWizardSchemaType } from '@/schemas';
import { NodifiEnumValuesLoanType } from '@/types/enums';
import { formatCurrency } from '@/utils';
import { FormControlLabel, FormHelperText, Radio, RadioGroup, Stack, Typography } from '@mui/material';
import { t } from 'i18next';
import { useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export interface CreateReferralSummaryFormProps {
  selectedReferralHub?: App.ReferralHubs.Data.ReferralHubData;
  referralHubsList: App.ReferralHubs.Data.ReferralHubData[];
  otherReferralHubsList?: App.ReferralHubs.Data.ReferralHubData[];
}

export const CreateReferralSummaryForm = ({
  selectedReferralHub,
  referralHubsList,
  otherReferralHubsList,
}: CreateReferralSummaryFormProps) => {
  const {
    control,
    watch,
    formState: { errors },
    setValue,
  } = useFormContext<CreateReferralWizardSchemaType>();

  const navigate = useNavigate();

  const { isForBusiness, firstName, lastName, mobileNumber, email, loanAmount, loanPurpose } =
    watch('createReferralForm');

  const showReferralType = useMemo(
    () => selectedReferralHub?.supportsCoPilot && isForBusiness,
    [isForBusiness, selectedReferralHub]
  );

  return (
    <Stack spacing={3}>
      <Stack spacing={2}>
        <Typography variant={'h4'}>Referral Summary</Typography>
        <LayoutGrid spacing={3} breakPoints={{ xs: 12, sm: 4, md: 3 }}>
          <KeyValue keyText="Client Name" valueText={`${firstName} ${lastName}`} />
          <KeyValue keyText="Mobile Number" valueText={mobileNumber} />
          <KeyValue keyText="Email" valueText={email} />
          <KeyValue keyText="Preferred Loan Amount" valueText={formatCurrency(loanAmount, 0)} />
          <KeyValue keyText="For greater than 50% business use" valueText={isForBusiness ? 'Yes' : 'No'} />
          <KeyValue
            keyText="Loan Purpose"
            valueText={loanPurpose ? t(`kinds:${loanPurpose}`) : NodifiEnumValuesLoanType.Unsecured}
          />
        </LayoutGrid>
      </Stack>

      <Stack spacing={2}>
        <Typography variant={'h4'}>Select the partner to send this referral to.</Typography>
        <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
          {referralHubsList.map((referralHub) => (
            <ReferralPartnerCard
              key={referralHub.id}
              referralHub={referralHub}
              selected={selectedReferralHub?.id}
              onSelect={(selected) =>
                referralHub.available &&
                selected &&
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
          label={`${selectedReferralHub?.name} Referral Type`}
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
                    {ReferralTypeOptions(selectedReferralHub).map((referral) => (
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

      {!!otherReferralHubsList?.length && (
        <Stack spacing={2} p={3} sx={(theme) => ({ backgroundColor: theme.palette.grey[100] })}>
          <Typography variant={'h4'}>Other marketplace partners.</Typography>
          <Typography>
            Visit the marketplace and create an agreement with the partners below to enable these options when sending a
            referral.
          </Typography>
          <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
            {otherReferralHubsList.map((referralHub) => (
              <ReferralOtherPartnerCard
                key={referralHub.id}
                referralHub={referralHub}
                onClick={() => navigate(`/marketplace/${referralHub.id}/agreement`)}
              />
            ))}
          </LayoutGrid>
          {errors?.createReferralFormSummary?.referralHubId && (
            <FormHelperText error>{errors.createReferralFormSummary.referralHubId?.message}</FormHelperText>
          )}
        </Stack>
      )}
    </Stack>
  );
};
