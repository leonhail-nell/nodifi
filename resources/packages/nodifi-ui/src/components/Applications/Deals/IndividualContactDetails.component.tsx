import { Stack } from '@mui/material';
import { formatPhoneWithPattern } from '@nodifi/utils';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';

interface IndividualContactDetailsProps {
  isLoading: boolean;
  phone?: string | null;
  email?: string | null;
}

export const IndividualContactDetails = ({ isLoading, phone, email }: IndividualContactDetailsProps) => {
  return (
    <Stack
      sx={(theme) => ({
        backgroundColor: theme.palette.grey[50],
        padding: theme.spacing(2),
      })}
      spacing={1}
    >
      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 4 }}>
        <KeyValue
          showSkeleton
          isLoading={isLoading}
          keyText="Phone"
          valueText={phone ? formatPhoneWithPattern(phone) : 'Not provided'}
        />
        <LayoutGridItem breakPoints={{ xs: 12, sm: 8 }}>
          <KeyValue showSkeleton isLoading={isLoading} keyText="Email" valueText={email ?? 'Not provided'} />
        </LayoutGridItem>
      </LayoutGrid>
    </Stack>
  );
};
