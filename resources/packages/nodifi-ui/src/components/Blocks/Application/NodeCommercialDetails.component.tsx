import { Stack } from '@mui/material';
import { BusinessDetails } from '../../Applications/BusinessDetails/BusinessDetails.component';
import { SectionHeader } from '../../Applications/SectionHeader.component';

interface NodeCommercialDetailsProps {
  registerRef: (id: string, element: HTMLElement | null) => void;
  handleDetailsEdit: () => void;
  individualBusinessData?: App.Enablement.Data.Responses.IndividualBusinessData;
}

export const NodeCommercialDetails = ({
  registerRef,
  handleDetailsEdit,
  individualBusinessData,
}: NodeCommercialDetailsProps) => {
  return (
    <Stack flexGrow={1} spacing={4} pb={4} sx={{ overflow: 'auto' }}>
      <Stack spacing={2} ref={(el) => registerRef('details', el)}>
        <SectionHeader title={'Details'} onEdit={handleDetailsEdit} />

        <BusinessDetails
          details={individualBusinessData!.businessDetails}
          businessChildrenData={individualBusinessData!.businessChildren}
        />
      </Stack>
    </Stack>
  );
};
