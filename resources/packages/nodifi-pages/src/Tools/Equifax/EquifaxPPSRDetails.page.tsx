import { tools as paths } from '@nodifi/paths/shared/tools.paths';
import {
  EquifaxPPSRDetailsContent,
  EquifaxTabs,
  NavigationBack,
  PageContainer,
  PageHeader,
  PageTitle,
  useEquifaxGetPPSRDetails,
} from '@nodifi/ui';
import { useNavigate, useParams } from 'react-router';

const EquifaxPPSRDetails = () => {
  const params = useParams();
  const navigate = useNavigate();
  const { data: reportData, isError, isFetching } = useEquifaxGetPPSRDetails(params?.id);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <NavigationBack
              label="Equifax Reports"
              buttonProps={{
                onClick: () => navigate(paths.tools.equifax.href(), { state: { tab: EquifaxTabs.ReportHistory } }),
              }}
            />
          }
          title={'PPSR Search'}
        />
      </PageHeader>
      {!isFetching && <EquifaxPPSRDetailsContent reportData={reportData} isError={isError} />}
    </PageContainer>
  );
};

export default EquifaxPPSRDetails;
