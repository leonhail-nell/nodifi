import WarningAmber from '@mui/icons-material/WarningAmber';
import { Alert, AlertTitle, MenuItem, Select, Stack, Typography } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';
import { referralHubAvailabilityOptions } from '../../constants';
import { useGetOwnedReferralHub } from '../../hooks';
import { ReferralHubAvailabilityFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const ReferralHubAvailabilityForm = () => {
  const { data: referralHub } = useGetOwnedReferralHub({ useErrorBoundary: true });

  const {
    control,
    formState: { errors },
  } = useFormContext<{ referralHubAvailability: ReferralHubAvailabilityFormSchemaType }>();

  return (
    <Stack spacing={2}>
      {!referralHub?.available && (
        <Alert icon={<WarningAmber fontSize={'small'} />} severity={'warning'} sx={{ width: '100%' }}>
          <AlertTitle>
            Hub closed for new referrals and referral agreements. Change your availability settings to remove this
            notice.
          </AlertTitle>
        </Alert>
      )}

      <Typography variant={'h3'}>Referral Hub Availability</Typography>

      <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={3}>
        <Typography>
          Manage the availability of your group for receiving referrals and your profile in the marketplace. Only when
          your hub is open will you be able to receive referrals from your referral partners.
        </Typography>

        <FieldWrapper
          fieldId={'referralHubAvailability'}
          label="Referral Hub Availability"
          error={!!errors.referralHubAvailability}
          errorMessage={errors.referralHubAvailability?.message}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'referralHubAvailability.availabilityType'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Select
                  inputProps={{ id: id, ref: ref }}
                  onChange={(e) => onChange(e.target.value)}
                  value={referralHubAvailabilityOptions.find((o) => o.value === value)?.value ?? ''}
                  error={error}
                  {...field}
                >
                  {referralHubAvailabilityOptions?.map((option) => (
                    <MenuItem key={option.value} value={option.value}>
                      {option.label}
                    </MenuItem>
                  ))}
                </Select>
              )}
            />
          )}
        />
      </LayoutGrid>
    </Stack>
  );
};
