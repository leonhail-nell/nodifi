import { FieldWrapper } from '@/components';
import { availabilityTypes, referralHubAvailabilityOptions } from '@/constants';
import { useGetReferralHubOwner, useToggleReferralHubAvailability } from '@/hooks';
import { MenuItem, Select, Stack } from '@mui/material';

export const ReferralHubAvailabilitySelector = () => {
  const { data } = useGetReferralHubOwner();
  const toggleAvailabilityMutation = useToggleReferralHubAvailability();

  return (
    <Stack>
      <FieldWrapper
        label="Availability"
        fieldId="availability"
        renderField={() => (
          <Select
            inputProps={{ id: 'availability' }}
            onChange={() => toggleAvailabilityMutation.mutate()}
            value={data?.available ? availabilityTypes.open : availabilityTypes.closed}
          >
            {referralHubAvailabilityOptions.map((option) => (
              <MenuItem key={option.label} value={option.value}>
                {option.label}
              </MenuItem>
            ))}
          </Select>
        )}
      />
    </Stack>
  );
};
