import {
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  StatementOfPositionForm,
} from '@/components';
import { useStatementOfPositionForm } from '@/hooks';
import { useMemo } from 'react';
import { FormProvider } from 'react-hook-form';

export const StatementOfPosition = () => {
  const { methods } = useStatementOfPositionForm();

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        variant: 'light',
        onClick: () => {
          /* TODO: Implement export functionality */
        },
      },
    ];
  }, []);

  return (
    <PageContainer size="lg">
      <PageHeader>
        <PageTitle title="Statement of Position" actions={pageActions} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <StatementOfPositionForm />
        </FormProvider>
      </PageContent>
    </PageContainer>
  );
};
