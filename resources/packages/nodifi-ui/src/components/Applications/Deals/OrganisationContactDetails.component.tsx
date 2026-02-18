import { Stack } from '@mui/material';
import { formatAbn, formatAcn } from '@nodifi/utils';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';

interface OrganisationContactDetailsProps {
  isLoading: boolean;
  legalName?: string | null;
  businessName?: string | null;
  abn?: string | null;
  acn?: string | null;
}

export const OrganisationContactDetails = ({
  isLoading,
  legalName,
  businessName,
  abn,
  acn,
}: OrganisationContactDetailsProps) => {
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
          keyText="Legal Entity Name"
          valueText={legalName || businessName || 'Not provided'}
        />
        <KeyValue showSkeleton isLoading={isLoading} keyText="ABN" valueText={abn ? formatAbn(abn) : 'Not provided'} />
        <KeyValue showSkeleton isLoading={isLoading} keyText="ACN" valueText={acn ? formatAcn(acn) : 'Not provided'} />
      </LayoutGrid>
    </Stack>
  );
};
