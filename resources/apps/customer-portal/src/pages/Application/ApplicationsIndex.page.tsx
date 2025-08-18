import { ApplicationCard } from '@/components/Application/ApplicationCard.component';
import { useCustomerApplications } from '@/hooks/Application/useCustomerApplications';
import { paths } from '@/routes';
import SummarizeOutlined from '@mui/icons-material/SummarizeOutlined';
import { LayoutGrid, PageContainer, PageContent, PageHeader, PageTitleWithIcon } from '@nodifi/ui';
import { Link } from 'react-router-dom';

const ApplicationsIndex = () => {
  const { data: applications } = useCustomerApplications();

  if (!applications) {
    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'md'} sx={{ paddingTop: 4, height: 'auto' }}>
      <PageHeader marginBottom={4}>
        <PageTitleWithIcon title={'My Applications'} icon={SummarizeOutlined} />
      </PageHeader>

      <PageContent width={'100%'}>
        <LayoutGrid breakPoints={{ xs: 12, sm: 6 }} spacing={4}>
          {applications.map((application) => (
            <Link key={application.guid} to={paths.applications.application.href(application.guid)}>
              <ApplicationCard
                productType={application.productType}
                loanDescription={application.loanDescription.split(',')}
                loanAmount={application.requiredLoanAmount.currency}
                status={application.status}
                locked={application.locked}
              />
            </Link>
          ))}
        </LayoutGrid>
      </PageContent>
    </PageContainer>
  );
};

export default ApplicationsIndex;
