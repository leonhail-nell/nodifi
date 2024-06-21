import {
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
  StatementOfPositionForm,
} from '@/components';
import { useStatementOfPositionForm, useStatementOfPositionFormExport } from '@/hooks';
import { useMemo } from 'react';
import { FormProvider } from 'react-hook-form';

export const StatementOfPosition = () => {
  const { methods } = useStatementOfPositionForm();

  const { getValues, handleSubmit } = methods;

  const { handleExport, isLoading } = useStatementOfPositionFormExport(getValues, handleSubmit);

  const pageActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        variant: 'light',
        onClick: handleExport,
        disabled: getValues('input.name') === '' || getValues('input.description') === '',
        loading: isLoading,
      },
    ];
  }, [handleExport, getValues, isLoading]);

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
