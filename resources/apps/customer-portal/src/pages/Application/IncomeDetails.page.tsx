import { IncomesEmpty } from '@/components/Income/IncomesEmpty.component';
import { IncomesIndex } from '@/components/Income/IncomesIndex.component';
import { paths } from '@/routes/paths';
import { NavigationBack, PageContainer, PageContent, PageHeader, PageTitle, useIncomes } from '@nodifi/ui';
import { useMemo } from 'react';
import { useParams } from 'react-router-dom';

const IncomeDetails = () => {
  const { applicationId, personId } = useParams();
  const { data: incomeData, isFetching } = useIncomes(applicationId, personId, { useErrorBoundary: true });

  const hasIncome = useMemo(
    () => (incomeData?.currentIncomes?.length ?? 0) > 0 || (incomeData?.previousIncomes?.length ?? 0) > 0,
    [incomeData]
  );

  if (!applicationId || !personId) {
    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ paddingTop: 4, height: 'auto' }}>
      <PageHeader>
        <NavigationBack to={paths.applications.application.href(applicationId)} />

        <PageTitle title={'Income & Employment History'} subtitle={incomeData?.name} />
      </PageHeader>

      <PageContent isLoading={isFetching}>
        {hasIncome ? (
          <IncomesIndex applicationId={applicationId} personId={personId} incomeData={incomeData} />
        ) : (
          <IncomesEmpty applicationId={applicationId} personId={personId} />
        )}
      </PageContent>
    </PageContainer>
  );
};

export default IncomeDetails;
