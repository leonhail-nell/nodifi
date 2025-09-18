import { Stack } from '@mui/material';
import { BusinessDetails } from '../../Applications/BusinessDetails/BusinessDetails.component';
import { BusinessFinancials } from '../../Applications/BusinessFinancials.component';
import { SectionHeader } from '../../Applications/SectionHeader.component';
import { AssetsAndLiabilitiesTable } from '../AssetsAndLiabilities/AssetsAndLiabilitiesTable.component';

interface NodeBusinessDetailsProps {
  registerRef: (id: string, element: HTMLElement | null) => void;
  handleDetailsEdit: () => void;
  handleFinancialsEdit: () => void;
  handleAssetsLiabilitiesEdit: () => void;
  individualBusinessData?: App.Enablement.Data.Responses.IndividualBusinessData;
}

export const NodeBusinessDetails = ({
  registerRef,
  handleDetailsEdit,
  individualBusinessData,
  handleFinancialsEdit,
  handleAssetsLiabilitiesEdit,
}: NodeBusinessDetailsProps) => {
  return (
    <Stack flexGrow={1} spacing={4} pb={4} sx={{ overflow: 'auto' }}>
      <Stack spacing={2} ref={(el) => registerRef('details', el)}>
        <SectionHeader title={'Details'} onEdit={handleDetailsEdit} />

        <BusinessDetails
          details={individualBusinessData!.businessDetails}
          businessChildrenData={individualBusinessData!.businessChildren}
        />
      </Stack>

      <Stack spacing={2} ref={(el) => registerRef('financials', el)}>
        <SectionHeader title={'Financials'} onEdit={handleFinancialsEdit} />

        <BusinessFinancials income={individualBusinessData!.businessIncome} />
      </Stack>

      <Stack spacing={2} ref={(el) => registerRef('assetsLiabilities', el)}>
        <SectionHeader title={'Assets & Liabilities'} onEdit={handleAssetsLiabilitiesEdit} />

        <AssetsAndLiabilitiesTable assetsLiabilities={individualBusinessData?.assetsLiabilities} showHeaderTotals />
      </Stack>
    </Stack>
  );
};
