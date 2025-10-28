import { ApplicationCard } from '@/components/Application/ApplicationCard.component';
import { useCustomerApplications } from '@/hooks/useCustomerApplications';
import SummarizeOutlined from '@mui/icons-material/SummarizeOutlined';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { EnumsApplicationsApplicationFormType } from '@nodifi/types';
import { LayoutGrid, PageContainer, PageContent, PageHeader, PageTitleWithIcon } from '@nodifi/ui';
import { Link } from 'react-router-dom';

const ApplicationsIndex = () => {
  const { data: applications, isLoading } = useCustomerApplications();

  if (!applications) {
    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'md'}>
      <PageHeader>
        <PageTitleWithIcon title={'My Applications'} icon={SummarizeOutlined} />
      </PageHeader>

      <PageContent isLoading={isLoading}>
        <LayoutGrid breakPoints={{ xs: 12, md: 6 }} spacing={4}>
          {applications.map((application) => (
            <Link
              key={application.guid}
              to={
                application.formType === EnumsApplicationsApplicationFormType.Individual
                  ? paths.applications.application.individual.href(application.guid)
                  : paths.applications.application.business.href(application.guid)
              }
            >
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
