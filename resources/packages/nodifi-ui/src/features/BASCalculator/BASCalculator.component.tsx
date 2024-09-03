import { BASCalculatorForm, PageContainer, PageContent, PageHeader, PageTitle, PageTitleProps } from '@/components';
import { useBusinessActivityStatementForm, useBusinessActivityStatementFormExport } from '@/hooks';
import { useMemo } from 'react';
import { FormProvider } from 'react-hook-form';

export const BASCalculator = () => {
  const { methods, getValues } = useBusinessActivityStatementForm();
  const { handleExport, isLoading } = useBusinessActivityStatementFormExport(getValues);

  const pageTitleActions = useMemo((): PageTitleProps['actions'] => {
    return [
      {
        label: 'Export',
        onClick: handleExport,
        variant: 'light',
        disabled: getValues('input.name') === '',
        loading: isLoading,
      },
    ];
  }, [handleExport, getValues, isLoading]);

  return (
    <PageContainer size={'lg'}>
      <PageHeader>
        <PageTitle title="BAS Profit Calculator" actions={pageTitleActions} />
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <BASCalculatorForm />
        </FormProvider>
      </PageContent>
    </PageContainer>
  );
};
