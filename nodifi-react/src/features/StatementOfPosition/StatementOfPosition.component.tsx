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
  const { methods, handleExport } = useStatementOfPositionForm();

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        variant: 'light',
        onClick: handleExport,
        disabled: !methods.getValues('input.description'),
      },
    ];
  }, [handleExport, methods]);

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
