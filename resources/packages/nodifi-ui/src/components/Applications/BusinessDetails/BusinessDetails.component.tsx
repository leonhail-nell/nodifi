import { KeyValue, LayoutGrid, LayoutGridItem, SectionHeader } from '@/components';
import { Stack } from '@mui/material';
import { BusinessPartTable } from './BusinessPartTable.component';

interface BusinessDetailsProps {
  children: App.Enablement.Data.Responses.BusinessChildrenData;
  details: App.Enablement.Data.Responses.BusinessDetailsData;
}

export const BusinessDetails = ({ children, details }: BusinessDetailsProps) => {
  return (
    <Stack spacing={2}>
      <SectionHeader title={'Details'} />

      <LayoutGrid breakPoints={{ xs: 12, sm: 4, md: 3 }} spacing={2}>
        <KeyValue keyText={'ABN'} valueText={details.abn} />

        {details.showAcnNumber && <KeyValue keyText={'ACN'} valueText={details.acn} />}

        <KeyValue keyText={'ABN Registration Date'} valueText={details.abnRegistrationDate} />

        <KeyValue keyText={'GST Registration Date'} valueText={details.gstRegistrationDate} />

        <KeyValue keyText={'Nature of Business'} valueText={details.natureOfBusiness} />

        <KeyValue keyText={'Registered Business Name'} valueText={details.registeredBusinessName} />

        <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }} spacing={2}>
          <KeyValue keyText={'Address'} valueText={details.fullAddress} />
        </LayoutGridItem>
      </LayoutGrid>

      <BusinessPartTable data={children.partners} />

      <BusinessPartTable data={children.trustees} />

      <BusinessPartTable data={children.beneficialOwners} />

      <BusinessPartTable data={children.directors} />
    </Stack>
  );
};
