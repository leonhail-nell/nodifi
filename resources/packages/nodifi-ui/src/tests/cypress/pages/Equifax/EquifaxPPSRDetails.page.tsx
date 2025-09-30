import { useNavigate, useParams } from 'react-router-dom';
import {
  EquifaxPPSRDetailsContent,
  NavigationBack,
  PageContainer,
  PageHeader,
  PageTitle,
} from '../../../../components';
import { EquifaxTabs } from '../../../../constants';
import { useEquifaxGetPPSRDetails } from '../../../../hooks';

export const EquifaxPPSRDetailsPage = () => {
  const params = useParams();
  const navigate = useNavigate();
  const { data: reportData, isError, isFetching } = useEquifaxGetPPSRDetails(params?.id);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label="Equifax Reports"
          buttonProps={{ onClick: () => navigate(`../../`, { state: { tab: EquifaxTabs.ReportHistory } }) }}
        />
        <PageTitle title={'PPSR Search'} />
      </PageHeader>
      {!isFetching && <EquifaxPPSRDetailsContent reportData={reportData} isError={isError} />}
    </PageContainer>
  );
};
