import {
  AssetsAndLiabilitiesTable,
  BusinessDetails,
  BusinessFinancials,
  PageContainer,
  PageContent,
  PageLoader,
  SectionHeader,
} from '@/components';
import { useGetIndividualBusinessDetails } from '@/hooks';
import { Stack } from '@mui/material';
import { useParams } from 'react-router-dom';

export const IndividualBusinessDetails = ({
  node,
}: {
  node: App.ApplicationForms.RoleTree.Data.Responses.NodeData;
}) => {
  const { application } = useParams();
  const { data: individualBusinessData, isLoading } = useGetIndividualBusinessDetails(application, node.entity.id, {
    useErrorBoundary: true,
  });

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageContent spacing={3} marginBlock={4}>
        <BusinessDetails
          details={individualBusinessData!.businessDetails}
          children={individualBusinessData!.businessChildren}
        />

        <BusinessFinancials income={individualBusinessData!.businessIncome} />

        <Stack spacing={2}>
          <SectionHeader title={'Assets & Liabilities'} />

          <AssetsAndLiabilitiesTable assetsLiabilities={individualBusinessData?.assetsLiabilities} showHeaderTotals />
        </Stack>
      </PageContent>
    </PageContainer>
  );
};
