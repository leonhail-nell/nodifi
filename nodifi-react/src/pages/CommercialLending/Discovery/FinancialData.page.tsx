import { FinancialScorecardForm, PageActions, PageContainer, PageContent, PageHeader, PageTitle } from '@/components';
import { useFinancialScorecardForm } from '@/hooks/FinancialScorecard/useFinancialScorecardForm';
import { FormProvider } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export const FinancialData = () => {
  const { methods, store } = useFinancialScorecardForm();

  const navigate = useNavigate();

  const { getValues } = methods;

  const aggregationMethod = getValues('aggregationMethod');

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="Financial Scorecard" />
      </PageHeader>

      <PageContent>
        <FormProvider {...methods}>
          <FinancialScorecardForm method={aggregationMethod} />
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{ text: 'Save', onClick: store }}
        secondaryAction={{ text: 'Cancel', onClick: () => navigate(-1) }}
      />
    </PageContainer>
  );
};
