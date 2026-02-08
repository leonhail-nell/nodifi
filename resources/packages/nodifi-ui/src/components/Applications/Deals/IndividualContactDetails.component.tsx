import { Stack } from '@mui/material';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';

interface IndividualContactDetailsProps {
  individual?: App.Crm.Individuals.Data.Responses.IndividualRowData | null;
}

export const IndividualContactDetails = ({ individual }: IndividualContactDetailsProps) => {
  if (!individual) return null;

  return (
    <Stack
      sx={(theme) => ({
        backgroundColor: theme.palette.grey[50],
        padding: theme.spacing(2),
      })}
      spacing={1}
    >
      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 4 }}>
        <KeyValue keyText="Phone" valueText={individual.phone ?? 'Not provided'} />
        <LayoutGridItem breakPoints={{ xs: 12, sm: 8 }}>
          <KeyValue keyText="Email" valueText={individual.email ?? 'Not provided'} />
        </LayoutGridItem>
      </LayoutGrid>
    </Stack>
  );
};
