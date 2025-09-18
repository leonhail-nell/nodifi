import { Stack } from '@mui/material';
import { format } from 'date-fns';
import { DateFormat } from '../../../constants';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { BusinessPartTable } from './BusinessPartTable.component';

interface BusinessDetailsProps {
  businessChildrenData: App.Enablement.Data.Responses.BusinessChildrenData;
  details: App.Enablement.Data.Responses.BusinessDetailsData;
}

export const BusinessDetails = ({ businessChildrenData, details }: BusinessDetailsProps) => {
  return (
    <Stack spacing={2} data-testid={'business-details-section'}>
      <LayoutGrid breakPoints={{ xs: 12, sm: 4, md: 3 }} spacing={2}>
        <KeyValue keyText={'ABN'} valueText={details.abn} />

        {details.showAcnNumber && <KeyValue keyText={'ACN'} valueText={details.acn} />}

        <KeyValue
          keyText={'ABN Registration Date'}
          valueText={details.abnRegistrationDate ? format(details.abnRegistrationDate, DateFormat.DAY_MONTH_YEAR) : ''}
        />

        <KeyValue
          keyText={'GST Registration Date'}
          valueText={details.gstRegistrationDate ? format(details.gstRegistrationDate, DateFormat.DAY_MONTH_YEAR) : ''}
        />

        <KeyValue keyText={'Nature of Business'} valueText={details.natureOfBusiness} />

        <KeyValue keyText={'Registered Business Name'} valueText={details.registeredBusinessName} />

        <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }} spacing={2}>
          <KeyValue keyText={'Address'} valueText={details.fullAddress} />
        </LayoutGridItem>
      </LayoutGrid>

      <BusinessPartTable data={businessChildrenData.partners} />

      <BusinessPartTable data={businessChildrenData.trustees} />

      <BusinessPartTable data={businessChildrenData.beneficialOwners} />

      <BusinessPartTable data={businessChildrenData.directors} />
    </Stack>
  );
};
