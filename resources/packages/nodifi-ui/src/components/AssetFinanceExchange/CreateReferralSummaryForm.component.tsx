import { FormHelperText, Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { NodifiEnumValuesLoanType } from '@nodifi/types';
import { formatCurrency } from '@nodifi/utils';
import { useFormContext } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';
import { CreateReferralWizardSchemaType } from '../../schemas';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { ReferralOtherPartnerCard } from './ReferralOtherPartnerCard.component';
import { ReferralPartnerCard } from './ReferralPartnerCard.component';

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
    watch,
    formState: { errors },
    setValue,
  } = useFormContext<CreateReferralWizardSchemaType>();

  const navigate = useNavigate();

  const { isForBusiness, firstName, lastName, mobileNumber, email, loanAmount, loanPurpose } =
    watch('createReferralForm');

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
