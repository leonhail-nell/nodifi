import { Stack } from '@mui/material';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';

interface OrganisationContactDetailsProps {
  organisation?: App.Crm.Organisations.Data.Responses.OrganisationRowData | null;
}

export const OrganisationContactDetails = ({ organisation }: OrganisationContactDetailsProps) => {
  if (!organisation) return null;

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
          keyText="Legal Entity Name"
          valueText={organisation.legalEntityName || organisation.name || 'Not provided'}
        />
        <KeyValue keyText="ABN" valueText={organisation.abn || 'Not provided'} />
        <KeyValue keyText="ACN" valueText={organisation.acn || 'Not provided'} />
      </LayoutGrid>
    </Stack>
  );
};
