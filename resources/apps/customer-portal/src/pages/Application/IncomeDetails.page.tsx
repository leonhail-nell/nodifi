import { IncomesEmpty } from '@/components/Income/IncomesEmpty.component';
import { IncomesIndex } from '@/components/Income/IncomesIndex.component';
import { paths } from '@/routes/paths';
import { NavigationBack, PageContainer, PageContent, PageHeader, PageTitle, useIncomes } from '@nodifi/ui';
import { useMemo } from 'react';
import { useParams } from 'react-router-dom';

const IncomeDetails = () => {
  const { application, person } = useParams();
  const { data: incomeData, isFetching } = useIncomes(application, person, { useErrorBoundary: true });

  const hasIncome = useMemo(
    () => (incomeData?.currentIncomes?.length ?? 0) > 0 || (incomeData?.previousIncomes?.length ?? 0) > 0,
    [incomeData]
  );

  if (!application || !person) {
    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ paddingTop: 4, height: 'auto' }}>
      <PageHeader>
        <NavigationBack to={paths.applications.application.href(application)} />

        <PageTitle title={'Income & Employment History'} subtitle={incomeData?.name} />
      </PageHeader>

      <PageContent isLoading={isFetching}>
        {hasIncome ? (
          <IncomesIndex applicationId={application} personId={person} incomeData={incomeData} />
        ) : (
          <IncomesEmpty applicationId={application} personId={person} />
        )}
      </PageContent>
    </PageContainer>
  );
};

export default IncomeDetails;
