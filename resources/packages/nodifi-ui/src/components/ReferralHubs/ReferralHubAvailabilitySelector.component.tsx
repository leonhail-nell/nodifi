import { MenuItem, Select, Stack } from '@mui/material';
import { availabilityTypes, referralHubAvailabilityOptions } from '../../constants';
import { useGetOwnedReferralHub, useToggleReferralHubAvailability } from '../../hooks';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const ReferralHubAvailabilitySelector = () => {
  const { data } = useGetOwnedReferralHub();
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
